typedef JsonMap = Map<String, dynamic>;

JsonMap asJsonMap(dynamic value) {
  if (value is Map<String, dynamic>) {
    return value;
  }

  if (value is Map) {
    return value.map((key, item) => MapEntry(key.toString(), item));
  }

  return <String, dynamic>{};
}

List<JsonMap> laravelList(dynamic responseData) {
  final root = asJsonMap(responseData);
  final data = root['data'];

  if (data is List) {
    return data.map(asJsonMap).toList();
  }

  if (responseData is List) {
    return responseData.map(asJsonMap).toList();
  }

  return const [];
}

JsonMap laravelObject(dynamic responseData) {
  final root = asJsonMap(responseData);
  final data = root['data'];

  if (data is Map) {
    return asJsonMap(data);
  }

  return root;
}
