import 'dart:async';

import 'package:crovia_sentinel/app/theme.dart';
import 'package:crovia_sentinel/core/widgets/app_feedback.dart';
import 'package:crovia_sentinel/state/providers.dart';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:geolocator/geolocator.dart';

class SosPage extends ConsumerStatefulWidget {
  const SosPage({super.key});

  @override
  ConsumerState<SosPage> createState() => _SosPageState();
}

class _SosPageState extends ConsumerState<SosPage> {
  var _type = 'accident';
  var _remaining = 0;
  var _sending = false;
  double? _latitude;
  double? _longitude;
  Timer? _timer;

  @override
  void dispose() {
    _timer?.cancel();
    super.dispose();
  }

  Future<void> _locate() async {
    try {
      final position = await _currentPosition();
      setState(() {
        _latitude = position.latitude;
        _longitude = position.longitude;
      });
      if (mounted) {
        showAppMessage(context, 'Position GPS validee.');
      }
    } catch (error) {
      if (mounted) {
        showAppMessage(context, error.toString(), error: true);
      }
    }
  }

  void _startCountdown() {
    if (_latitude == null || _longitude == null) {
      showAppMessage(context, 'Validez votre position GPS avant le SOS.', error: true);
      return;
    }

    _timer?.cancel();
    SystemSound.play(SystemSoundType.alert);
    setState(() => _remaining = 5);
    _timer = Timer.periodic(const Duration(seconds: 1), (timer) {
      if (_remaining <= 1) {
        timer.cancel();
        _send();
      } else {
        setState(() => _remaining -= 1);
      }
    });
  }

  Future<void> _send() async {
    setState(() {
      _remaining = 0;
      _sending = true;
    });

    try {
      await ref.read(sosServiceProvider).create(
            emergencyType: _type,
            latitude: _latitude!,
            longitude: _longitude!,
          );
      ref.invalidate(sosAlertsProvider);
      if (mounted) {
        showAppMessage(context, 'SOS envoye. Autorite proche alertee.');
      }
    } catch (error) {
      if (mounted) {
        showAppMessage(context, errorMessage(error), error: true);
      }
    } finally {
      if (mounted) {
        setState(() => _sending = false);
      }
    }
  }

  void _cancel() {
    _timer?.cancel();
    setState(() => _remaining = 0);
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('SOS')),
      body: ListView(
        padding: const EdgeInsets.all(20),
        children: [
          Container(
            padding: const EdgeInsets.all(22),
            decoration: BoxDecoration(
              color: CroviaTheme.red,
              borderRadius: BorderRadius.circular(24),
            ),
            child: const Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Icon(Icons.sos, color: Colors.white, size: 52),
                SizedBox(height: 14),
                Text(
                  'Alerte urgente',
                  style: TextStyle(
                    color: Colors.white,
                    fontSize: 26,
                    fontWeight: FontWeight.w900,
                  ),
                ),
                SizedBox(height: 6),
                Text(
                  'Le SOS est envoye avec votre compte citoyen et votre GPS.',
                  style: TextStyle(color: Colors.white70),
                ),
              ],
            ),
          ),
          const SizedBox(height: 18),
          DropdownButtonFormField<String>(
            initialValue: _type,
            decoration: const InputDecoration(labelText: 'Type urgence'),
            items: const [
              DropdownMenuItem(value: 'accident', child: Text('Accident')),
              DropdownMenuItem(value: 'medical', child: Text('Urgence medicale')),
              DropdownMenuItem(value: 'fire', child: Text('Incendie')),
              DropdownMenuItem(value: 'crime', child: Text('Securite / crime')),
              DropdownMenuItem(value: 'other', child: Text('Autre')),
            ],
            onChanged: (value) => setState(() => _type = value ?? 'accident'),
          ),
          const SizedBox(height: 12),
          OutlinedButton.icon(
            onPressed: _sending ? null : _locate,
            icon: const Icon(Icons.my_location),
            label: Text(_latitude == null ? 'Valider ma position' : 'Position validee'),
          ),
          const SizedBox(height: 16),
          if (_remaining > 0)
            Card(
              child: Padding(
                padding: const EdgeInsets.all(18),
                child: Column(
                  children: [
                    const Text('Envoi du SOS dans'),
                    Text(
                      '$_remaining',
                      style: Theme.of(context).textTheme.displayMedium?.copyWith(
                            fontWeight: FontWeight.w900,
                            color: CroviaTheme.red,
                          ),
                    ),
                    OutlinedButton(onPressed: _cancel, child: const Text('Annuler')),
                  ],
                ),
              ),
            )
          else
            ElevatedButton.icon(
              onPressed: _sending ? null : _startCountdown,
              style: ElevatedButton.styleFrom(
                backgroundColor: CroviaTheme.red,
                minimumSize: const Size.fromHeight(64),
              ),
              icon: _sending
                  ? const SizedBox(
                      height: 18,
                      width: 18,
                      child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2),
                    )
                  : const Icon(Icons.sos),
              label: const Text('CONFIRMER LE SOS'),
            ),
        ],
      ),
    );
  }
}

Future<Position> _currentPosition() async {
  final enabled = await Geolocator.isLocationServiceEnabled();
  if (!enabled) {
    throw Exception('Activez la localisation du telephone.');
  }

  var permission = await Geolocator.checkPermission();
  if (permission == LocationPermission.denied) {
    permission = await Geolocator.requestPermission();
  }

  if (permission == LocationPermission.denied ||
      permission == LocationPermission.deniedForever) {
    throw Exception('Permission GPS refusee.');
  }

  return Geolocator.getCurrentPosition(
    locationSettings: const LocationSettings(accuracy: LocationAccuracy.high),
  );
}
