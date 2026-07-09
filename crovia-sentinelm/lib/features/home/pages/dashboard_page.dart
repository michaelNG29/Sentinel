import 'package:crovia_sentinel/app/theme.dart';
import 'package:crovia_sentinel/core/widgets/stat_card.dart';
import 'package:crovia_sentinel/features/incidents/pages/incident_form_page.dart';
import 'package:crovia_sentinel/features/missing_persons/pages/missing_person_form_page.dart';
import 'package:crovia_sentinel/state/auth_controller.dart';
import 'package:crovia_sentinel/state/providers.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

class DashboardPage extends ConsumerWidget {
  const DashboardPage({super.key, required this.onGoToTab});

  final ValueChanged<int> onGoToTab;

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final user = ref.watch(authControllerProvider).value ?.user;
    final incidents = ref.watch(incidentsProvider).value ?? const [];
    final sos = ref.watch(sosAlertsProvider).value ?? const [];
    final agencies = ref.watch(agenciesProvider).value ?? const [];
    final missing = ref.watch(missingPeopleProvider).value ?? const [];

    return Scaffold(
      appBar: AppBar(title: const Text('Centre citoyen')),
      body: RefreshIndicator(
        onRefresh: () async {
          ref.invalidate(incidentsProvider);
          ref.invalidate(sosAlertsProvider);
          ref.invalidate(agenciesProvider);
          ref.invalidate(missingPeopleProvider);
        },
        child: ListView(
          padding: const EdgeInsets.all(18),
          children: [
            Container(
              padding: const EdgeInsets.all(20),
              decoration: BoxDecoration(
                color: CroviaTheme.navy,
                borderRadius: BorderRadius.circular(22),
              ),
              child: Row(
                children: [
                  const CircleAvatar(
                    radius: 26,
                    backgroundColor: CroviaTheme.orange,
                    child: Icon(Icons.person, color: Colors.white),
                  ),
                  const SizedBox(width: 14),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          'Bonjour ${user?.firstName ?? ''}',
                          style: const TextStyle(
                            color: Colors.white,
                            fontSize: 19,
                            fontWeight: FontWeight.w900,
                          ),
                        ),
                        const SizedBox(height: 4),
                        const Text(
                          'Vos operations sont tracees avec votre compte public.',
                          style: TextStyle(color: Colors.white70),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 18),
            GridView.count(
              crossAxisCount: 2,
              crossAxisSpacing: 12,
              mainAxisSpacing: 12,
              shrinkWrap: true,
              physics: const NeverScrollableScrollPhysics(),
              childAspectRatio: 1.15,
              children: [
                StatCard(
                  title: 'Incidents',
                  value: '${incidents.length}',
                  icon: Icons.warning_amber,
                  color: CroviaTheme.red,
                ),
                StatCard(
                  title: 'SOS',
                  value: '${sos.length}',
                  icon: Icons.sos,
                  color: CroviaTheme.orange,
                ),
                StatCard(
                  title: 'Agences',
                  value: '${agencies.length}',
                  icon: Icons.apartment,
                  color: CroviaTheme.blue,
                ),
                StatCard(
                  title: 'Disparitions',
                  value: '${missing.length}',
                  icon: Icons.person_search,
                  color: Colors.teal,
                ),
              ],
            ),
            const SizedBox(height: 18),
            ElevatedButton.icon(
              onPressed: () => onGoToTab(2),
              style: ElevatedButton.styleFrom(
                backgroundColor: CroviaTheme.red,
                minimumSize: const Size.fromHeight(64),
              ),
              icon: const Icon(Icons.sos),
              label: const Text('SOS D URGENCE'),
            ),
            const SizedBox(height: 12),
            Row(
              children: [
                Expanded(
                  child: OutlinedButton.icon(
                    onPressed: () => Navigator.of(context).push(
                      MaterialPageRoute(builder: (_) => const IncidentFormPage()),
                    ),
                    icon: const Icon(Icons.add_alert),
                    label: const Text('Incident'),
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: OutlinedButton.icon(
                    onPressed: () => Navigator.of(context).push(
                      MaterialPageRoute(
                        builder: (_) => const MissingPersonFormPage(),
                      ),
                    ),
                    icon: const Icon(Icons.person_search),
                    label: const Text('Disparition'),
                  ),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }
}
