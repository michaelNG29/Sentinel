import 'package:crovia_sentinel/core/utils/json.dart';

class SosAlert {
  const SosAlert({
    required this.id,
    required this.emergencyType,
    required this.status,
    required this.latitude,
    required this.longitude,
    this.agencyName,
    this.createdAt,
  });

  final int id;
  final String emergencyType;
  final String status;
  final double latitude;
  final double longitude;
  final String? agencyName;
  final DateTime? createdAt;

  factory SosAlert.fromJson(JsonMap json) {
    return SosAlert(
      id: int.tryParse('${json['id'] ?? 0}') ?? 0,
      emergencyType: '${json['emergency_type'] ?? 'other'}',
      status: '${json['status'] ?? 'pending'}',
      latitude: double.tryParse('${json['latitude'] ?? 0}') ?? 0,
      longitude: double.tryParse('${json['longitude'] ?? 0}') ?? 0,
      agencyName: asJsonMap(json['agency'])['name']?.toString(),
      createdAt: DateTime.tryParse('${json['created_at'] ?? ''}'),
    );
  }
}
