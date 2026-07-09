import 'package:crovia_sentinel/core/widgets/empty_state.dart';
import 'package:crovia_sentinel/models/agency.dart';
import 'package:crovia_sentinel/state/providers.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

class AgenciesPage extends ConsumerWidget {
  const AgenciesPage({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final agencies = ref.watch(agenciesProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('Agences proches')),
      body: agencies.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (error, _) => EmptyState(
          icon: Icons.cloud_off,
          title: 'Chargement impossible',
          message: error.toString(),
        ),
        data: (items) {
          if (items.isEmpty) {
            return const EmptyState(
              icon: Icons.apartment,
              title: 'Aucune agence',
              message: 'Les agences configurees dans Laravel apparaitront ici.',
            );
          }

          return RefreshIndicator(
            onRefresh: () async => ref.invalidate(agenciesProvider),
            child: ListView.separated(
              padding: const EdgeInsets.all(16),
              itemBuilder: (context, index) => _AgencyTile(agency: items[index]),
              separatorBuilder: (_, _) => const SizedBox(height: 10),
              itemCount: items.length,
            ),
          );
        },
      ),
    );
  }
}

class _AgencyTile extends StatelessWidget {
  const _AgencyTile({required this.agency});

  final Agency agency;

  @override
  Widget build(BuildContext context) {
    return Card(
      child: ListTile(
        leading: const CircleAvatar(child: Icon(Icons.apartment)),
        title: Text(agency.name, style: const TextStyle(fontWeight: FontWeight.w900)),
        subtitle: Text(
          [
            agency.type,
            agency.address,
            agency.phone,
          ].whereType<String>().where((item) => item.isNotEmpty).join(' - '),
        ),
        trailing: const Icon(Icons.chevron_right),
      ),
    );
  }
}
