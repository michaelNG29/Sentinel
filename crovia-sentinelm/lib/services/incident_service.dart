import 'package:crovia_sentinel/core/network/api_client.dart';
import 'package:crovia_sentinel/core/network/api_exception.dart';
import 'package:crovia_sentinel/core/utils/json.dart';
import 'package:crovia_sentinel/models/incident.dart';
import 'package:dio/dio.dart';

class IncidentService {
  IncidentService(this._client);

  final ApiClient _client;

  Future<List<Incident>> all() async {
    try {
      final response = await _client.dio.get('/incidents');
      return laravelList(response.data).map(Incident.fromJson).toList();
    } on DioException catch (error) {
      throw ApiException.fromDio(error);
    }
  }

  Future<Incident> create(Map<String, dynamic> payload) async {
    try {
      final response = await _client.dio.post('/incidents', data: payload);
      return Incident.fromJson(laravelObject(response.data));
    } on DioException catch (error) {
      throw ApiException.fromDio(error);
    }
  }
}
