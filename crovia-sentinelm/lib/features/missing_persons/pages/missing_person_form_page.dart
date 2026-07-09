import 'package:crovia_sentinel/core/widgets/app_feedback.dart';
import 'package:crovia_sentinel/core/widgets/loading_button.dart';
import 'package:crovia_sentinel/state/providers.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:geolocator/geolocator.dart';

class MissingPersonFormPage extends ConsumerStatefulWidget {
  const MissingPersonFormPage({super.key});

  @override
  ConsumerState<MissingPersonFormPage> createState() => _MissingPersonFormPageState();
}

class _MissingPersonFormPageState extends ConsumerState<MissingPersonFormPage> {
  final _formKey = GlobalKey<FormState>();
  final _firstName = TextEditingController();
  final _lastName = TextEditingController();
  final _age = TextEditingController();
  final _location = TextEditingController();
  final _photo = TextEditingController(text: 'mobile-report');
  var _gender = 'male';
  double? _latitude;
  double? _longitude;
  var _loading = false;

  @override
  void dispose() {
    _firstName.dispose();
    _lastName.dispose();
    _age.dispose();
    _location.dispose();
    _photo.dispose();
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

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) {
      return;
    }

    if (_latitude == null || _longitude == null) {
      showAppMessage(context, 'Validez la derniere position connue.', error: true);
      return;
    }

    setState(() => _loading = true);
    try {
      await ref.read(missingPersonServiceProvider).create({
        'first_name': _firstName.text.trim(),
        'last_name': _lastName.text.trim(),
        'gender': _gender,
        'age': _age.text.trim(),
        'photo': _photo.text.trim().isEmpty ? 'mobile-report' : _photo.text.trim(),
        'last_seen_location': _location.text.trim(),
        'last_seen_latitude': _latitude,
        'last_seen_longitude': _longitude,
      });
      ref.invalidate(missingPeopleProvider);
      if (mounted) {
        showAppMessage(context, 'Dossier de disparition envoye.');
        Navigator.of(context).pop();
      }
    } catch (error) {
      if (mounted) {
        showAppMessage(context, errorMessage(error), error: true);
      }
    } finally {
      if (mounted) {
        setState(() => _loading = false);
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Declarer une disparition')),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(18),
        child: Form(
          key: _formKey,
          child: Column(
            children: [
              TextFormField(
                controller: _firstName,
                decoration: const InputDecoration(labelText: 'Prenom'),
                validator: _required,
              ),
              const SizedBox(height: 12),
              TextFormField(
                controller: _lastName,
                decoration: const InputDecoration(labelText: 'Nom'),
                validator: _required,
              ),
              const SizedBox(height: 12),
              DropdownButtonFormField<String>(
                initialValue: _gender,
                decoration: const InputDecoration(labelText: 'Genre'),
                items: const [
                  DropdownMenuItem(value: 'male', child: Text('Homme')),
                  DropdownMenuItem(value: 'female', child: Text('Femme')),
                ],
                onChanged: (value) => setState(() => _gender = value ?? 'male'),
              ),
              const SizedBox(height: 12),
              TextFormField(
                controller: _age,
                decoration: const InputDecoration(labelText: 'Age'),
              ),
              const SizedBox(height: 12),
              TextFormField(
                controller: _location,
                decoration: const InputDecoration(labelText: 'Dernier lieu vu'),
                validator: _required,
              ),
              const SizedBox(height: 12),
              TextFormField(
                controller: _photo,
                decoration: const InputDecoration(labelText: 'Photo ou reference'),
                validator: _required,
              ),
              const SizedBox(height: 12),
              OutlinedButton.icon(
                onPressed: _locate,
                icon: const Icon(Icons.my_location),
                label: Text(_latitude == null ? 'Valider la position' : 'Position validee'),
              ),
              const SizedBox(height: 18),
              LoadingButton(
                label: 'Envoyer le dossier',
                loading: _loading,
                onPressed: _submit,
              ),
            ],
          ),
        ),
      ),
    );
  }

  String? _required(String? value) {
    if (value == null || value.trim().isEmpty) {
      return 'Champ obligatoire';
    }
    return null;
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
