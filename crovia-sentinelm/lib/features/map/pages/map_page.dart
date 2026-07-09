import 'package:crovia_sentinel/app/theme.dart';
import 'package:crovia_sentinel/state/providers.dart';
import 'package:flutter/material.dart';
import 'package:flutter_map/flutter_map.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:latlong2/latlong.dart';

class MapPage extends ConsumerWidget {
  const MapPage({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final incidents = ref.watch(incidentsProvider).value ?? const [];
    final markers = incidents
        .where((incident) => incident.latitude != null && incident.longitude != null)
        .map(
          (incident) => Marker(
            point: LatLng(incident.latitude!, incident.longitude!),
            width: 44,
            height: 44,
            child: Tooltip(
              message: incident.title,
              child: const Icon(
                Icons.location_pin,
                color: CroviaTheme.red,
                size: 42,
              ),
            ),
          ),
        )
        .toList();

    return Scaffold(
      appBar: AppBar(title: const Text('Carte')),
      body: FlutterMap(
        options: const MapOptions(
          initialCenter: LatLng(5.9631, 10.1591),
          initialZoom: 6.2,
        ),
        children: [
          TileLayer(
            urlTemplate: 'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
            userAgentPackageName: 'com.crovia.sentinel',
          ),
          MarkerLayer(markers: markers),
        ],
      ),
    );
  }
}
