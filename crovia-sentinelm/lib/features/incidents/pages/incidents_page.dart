import 'package:crovia_sentinel/core/widgets/empty_state.dart';
import 'package:crovia_sentinel/features/incidents/pages/incident_form_page.dart';
import 'package:crovia_sentinel/models/incident.dart';
import 'package:crovia_sentinel/state/providers.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

class IncidentsPage extends ConsumerWidget {
  const IncidentsPage({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final incidents = ref.watch(incidentsProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('Incidents')),
      body: incidents.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (error, _) => EmptyState(
          icon: Icons.cloud_off,
          title: 'Chargement impossible',
          message: error.toString(),
        ),
        data: (items) {
          if (items.isEmpty) {
            return const EmptyState(
              icon: Icons.warning_amber,
              title: 'Aucun incident',
              message: 'Les incidents declares apparaitront ici.',
            );
          }

          return RefreshIndicator(
            onRefresh: () async => ref.invalidate(incidentsProvider),
            child: ListView.separated(
              padding: const EdgeInsets.all(16),
              itemCount: items.length,
              separatorBuilder: (_, _) => const SizedBox(height: 10),
              itemBuilder: (context, index) => _IncidentTile(incident: items[index]),
            ),
          );
        },
      ),
      floatingActionButton: FloatingActionButton.extended(
        onPressed: () => Navigator.of(context).push(
          MaterialPageRoute(builder: (_) => const IncidentFormPage()),
        ),
        icon: const Icon(Icons.add),
        label: const Text('Declarer'),
      ),
    );
  }
}

class _IncidentTile extends StatelessWidget {
  const _IncidentTile({required this.incident});

  final Incident incident;

  @override
  Widget build(BuildContext context) {
    return Card(
      child: ListTile(
        leading: const CircleAvatar(child: Icon(Icons.warning_amber)),
        title: Text(
          incident.title,
          style: const TextStyle(fontWeight: FontWeight.w900),
        ),
        subtitle: Text(
          [
            incident.typeName,
            incident.address,
            incident.agencyName,
          ].whereType<String>().where((item) => item.isNotEmpty).join(' - '),
        ),
        trailing: Chip(label: Text(incident.status)),
      ),
    );
  }
}
