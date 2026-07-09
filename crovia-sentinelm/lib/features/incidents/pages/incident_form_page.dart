import 'package:crovia_sentinel/core/widgets/app_feedback.dart';
import 'package:crovia_sentinel/core/widgets/loading_button.dart';
import 'package:crovia_sentinel/models/incident_taxonomy.dart';
import 'package:crovia_sentinel/state/providers.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:geolocator/geolocator.dart';

class IncidentFormPage extends ConsumerStatefulWidget {
  const IncidentFormPage({super.key});

  @override
  ConsumerState<IncidentFormPage> createState() => _IncidentFormPageState();
}

class _IncidentFormPageState extends ConsumerState<IncidentFormPage> {
  final _formKey = GlobalKey<FormState>();
  final _title = TextEditingController();
  final _description = TextEditingController();
  final _address = TextEditingController();
  var _severity = 'medium';
  int? _categoryId;
  int? _typeId;
  double? _latitude;
  double? _longitude;
  var _loading = false;

  @override
  void dispose() {
    _title.dispose();
    _description.dispose();
    _address.dispose();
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
    if (!_formKey.currentState!.validate() || _categoryId == null || _typeId == null) {
      showAppMessage(context, 'Completez la categorie et le type.', error: true);
      return;
    }

    setState(() => _loading = true);
    try {
      await ref.read(incidentServiceProvider).create({
        'title': _title.text.trim(),
        'description': _description.text.trim(),
        'incident_category_id': _categoryId,
        'incident_type_id': _typeId,
        'severity': _severity,
        'location_address': _address.text.trim(),
        'address': _address.text.trim(),
        if (_latitude != null) 'location_latitude': _latitude,
        if (_longitude != null) 'location_longitude': _longitude,
      });
      ref.invalidate(incidentsProvider);
      if (mounted) {
        showAppMessage(context, 'Incident envoye aux autorites.');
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
    final taxonomy = ref.watch(incidentTaxonomyProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('Declarer un incident')),
      body: taxonomy.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (error, _) => Center(child: Text(error.toString())),
        data: (data) => _form(data),
      ),
    );
  }

  Widget _form(IncidentTaxonomy taxonomy) {
    final types = taxonomy.types
        .where((type) => _categoryId == null || type.categoryId == _categoryId)
        .toList();

    return SingleChildScrollView(
      padding: const EdgeInsets.all(18),
      child: Form(
        key: _formKey,
        child: Column(
          children: [
            TextFormField(
              controller: _title,
              decoration: const InputDecoration(labelText: 'Titre'),
              validator: _required,
            ),
            const SizedBox(height: 12),
            DropdownButtonFormField<int>(
              initialValue: _categoryId,
              decoration: const InputDecoration(labelText: 'Categorie'),
              items: taxonomy.categories
                  .map((item) => DropdownMenuItem(value: item.id, child: Text(item.name)))
                  .toList(),
              onChanged: (value) => setState(() {
                _categoryId = value;
                _typeId = null;
              }),
            ),
            const SizedBox(height: 12),
            DropdownButtonFormField<int>(
              initialValue: _typeId,
              decoration: const InputDecoration(labelText: 'Type'),
              items: types
                  .map((item) => DropdownMenuItem(value: item.id, child: Text(item.name)))
                  .toList(),
              onChanged: (value) => setState(() => _typeId = value),
            ),
            const SizedBox(height: 12),
            DropdownButtonFormField<String>(
              initialValue: _severity,
              decoration: const InputDecoration(labelText: 'Priorite'),
              items: const [
                DropdownMenuItem(value: 'low', child: Text('Faible')),
                DropdownMenuItem(value: 'medium', child: Text('Moyenne')),
                DropdownMenuItem(value: 'high', child: Text('Elevee')),
                DropdownMenuItem(value: 'critical', child: Text('Critique')),
              ],
              onChanged: (value) => setState(() => _severity = value ?? 'medium'),
            ),
            const SizedBox(height: 12),
            TextFormField(
              controller: _address,
              decoration: const InputDecoration(labelText: 'Localisation'),
              validator: _required,
            ),
            const SizedBox(height: 12),
            TextFormField(
              controller: _description,
              minLines: 4,
              maxLines: 7,
              decoration: const InputDecoration(labelText: 'Description'),
              validator: _required,
            ),
            const SizedBox(height: 12),
            OutlinedButton.icon(
              onPressed: _locate,
              icon: const Icon(Icons.my_location),
              label: Text(
                _latitude == null ? 'Valider ma position GPS' : 'Position GPS validee',
              ),
            ),
            const SizedBox(height: 18),
            LoadingButton(
              label: 'Envoyer le signalement',
              loading: _loading,
              onPressed: _submit,
            ),
          ],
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
