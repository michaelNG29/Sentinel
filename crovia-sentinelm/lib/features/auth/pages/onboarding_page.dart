import 'package:flutter/material.dart';

class OnboardingPage extends StatelessWidget {
  const OnboardingPage({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: PageView(
        children: [

          _page(
            icon: Icons.warning_amber,
            title: "Signalez les incidents",
            desc:
                "Partagez rapidement les situations dangereuses.",
          ),

          _page(
            icon: Icons.sos,
            title: "SOS Instantané",
            desc:
                "Alertez les autorités en un seul clic.",
          ),

          _page(
            icon: Icons.map,
            title: "Protection en temps réel",
            desc:
                "Suivez les alertes autour de vous.",
          ),
        ],
      ),
    );
  }

  Widget _page({
    required IconData icon,
    required String title,
    required String desc,
  }) {
    return Padding(
      padding: const EdgeInsets.all(30),
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [

          Icon(
            icon,
            size: 140,
            color: const Color(0xffFF6B00),
          ),

          const SizedBox(height: 40),

          Text(
            title,
            textAlign: TextAlign.center,
            style: const TextStyle(
              fontSize: 28,
              fontWeight: FontWeight.bold,
            ),
          ),

          const SizedBox(height: 20),

          Text(
            desc,
            textAlign: TextAlign.center,
          ),
        ],
      ),
    );
  }
}