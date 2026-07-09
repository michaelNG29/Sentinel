import 'package:crovia_sentinel/features/agencies/pages/agencies_page.dart';
import 'package:crovia_sentinel/features/home/pages/dashboard_page.dart';
import 'package:crovia_sentinel/features/incidents/pages/incidents_page.dart';
import 'package:crovia_sentinel/features/map/pages/map_page.dart';
import 'package:crovia_sentinel/features/profile/pages/profile_page.dart';
import 'package:crovia_sentinel/features/sos/pages/sos_page.dart';
import 'package:flutter/material.dart';

class AppShell extends StatefulWidget {
  const AppShell({super.key});

  @override
  State<AppShell> createState() => _AppShellState();
}

class _AppShellState extends State<AppShell> {
  int _index = 0;

  void _goTo(int index) => setState(() => _index = index);

  @override
  Widget build(BuildContext context) {
    final pages = [
      DashboardPage(onGoToTab: _goTo),
      const IncidentsPage(),
      const SosPage(),
      const MapPage(),
      const AgenciesPage(),
      const ProfilePage(),
    ];

    return Scaffold(
      body: IndexedStack(index: _index, children: pages),
      bottomNavigationBar: NavigationBar(
        selectedIndex: _index,
        onDestinationSelected: _goTo,
        destinations: const [
          NavigationDestination(icon: Icon(Icons.dashboard_outlined), label: 'Accueil'),
          NavigationDestination(icon: Icon(Icons.warning_amber), label: 'Incidents'),
          NavigationDestination(icon: Icon(Icons.sos), label: 'SOS'),
          NavigationDestination(icon: Icon(Icons.map_outlined), label: 'Carte'),
          NavigationDestination(icon: Icon(Icons.apartment), label: 'Agences'),
          NavigationDestination(icon: Icon(Icons.person_outline), label: 'Profil'),
        ],
      ),
    );
  }
}
