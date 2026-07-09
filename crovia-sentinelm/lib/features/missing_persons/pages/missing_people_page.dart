import 'package:crovia_sentinel/core/widgets/empty_state.dart';
import 'package:crovia_sentinel/features/missing_persons/pages/missing_person_form_page.dart';
import 'package:crovia_sentinel/models/missing_person.dart';
import 'package:crovia_sentinel/state/providers.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

class MissingPeoplePage extends ConsumerWidget {
  const MissingPeoplePage({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final missingPeople = ref.watch(missingPeopleProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('Personnes disparues')),
      body: missingPeople.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (error, _) => EmptyState(
          icon: Icons.cloud_off,
          title: 'Chargement impossible',
          message: error.toString(),
        ),
        data: (items) {
          if (items.isEmpty) {
            return const EmptyState(
              icon: Icons.person_search,
              title: 'Aucun dossier',
              message: 'Les declarations de disparition apparaitront ici.',
            );
          }

          return ListView.separated(
            padding: const EdgeInsets.all(16),
            itemBuilder: (context, index) => _MissingTile(person: items[index]),
            separatorBuilder: (_, _) => const SizedBox(height: 10),
            itemCount: items.length,
          );
        },
      ),
      floatingActionButton: FloatingActionButton.extended(
        onPressed: () => Navigator.of(context).push(
          MaterialPageRoute(builder: (_) => const MissingPersonFormPage()),
        ),
        icon: const Icon(Icons.add),
        label: const Text('Declarer'),
      ),
    );
  }
}

class _MissingTile extends StatelessWidget {
  const _MissingTile({required this.person});

  final MissingPerson person;

  @override
  Widget build(BuildContext context) {
    return Card(
      child: ListTile(
        leading: const CircleAvatar(child: Icon(Icons.person_search)),
        title: Text(person.fullName, style: const TextStyle(fontWeight: FontWeight.w900)),
        subtitle: Text(
          [
            person.age,
            person.lastSeenLocation,
          ].whereType<String>().where((item) => item.isNotEmpty).join(' - '),
        ),
        trailing: Chip(label: Text(person.status)),
      ),
    );
  }
}
