import 'package:crovia_sentinel/core/network/api_client.dart';
import 'package:crovia_sentinel/core/network/api_exception.dart';
import 'package:crovia_sentinel/core/utils/json.dart';
import 'package:crovia_sentinel/models/sos_alert.dart';
import 'package:dio/dio.dart';

class SosService {
  SosService(this._client);

  final ApiClient _client;

  Future<List<SosAlert>> all() async {
    try {
      final response = await _client.dio.get('/sos-alerts');
      return laravelList(response.data).map(SosAlert.fromJson).toList();
    } on DioException catch (error) {
      throw ApiException.fromDio(error);
    }
  }

  Future<SosAlert> create({
    required String emergencyType,
    required double latitude,
    required double longitude,
  }) async {
    try {
      final response = await _client.dio.post(
        '/sos-alerts',
        data: {
          'emergency_type': emergencyType,
          'latitude': latitude,
          'longitude': longitude,
        },
      );
      return SosAlert.fromJson(laravelObject(response.data));
    } on DioException catch (error) {
      throw ApiException.fromDio(error);
    }
  }
}
