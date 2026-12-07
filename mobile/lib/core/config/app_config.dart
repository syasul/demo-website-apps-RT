enum AppFlavor { dev, staging, prod }

class AppConfig {
  const AppConfig({required this.flavor, required this.apiBaseUrl});

  final AppFlavor flavor;
  final String apiBaseUrl;

  factory AppConfig.fromEnv() {
    const rawFlavor = String.fromEnvironment('FLAVOR', defaultValue: 'dev');
    const customUrl = String.fromEnvironment('API_BASE_URL');

    final flavor = switch (rawFlavor) {
      'prod' => AppFlavor.prod,
      'staging' => AppFlavor.staging,
      _ => AppFlavor.dev,
    };

    final defaultUrl = switch (flavor) {
      AppFlavor.prod => 'https://api.rtpro.id/api/v1',
      AppFlavor.staging => 'https://staging-api.rtpro.id/api/v1',
      AppFlavor.dev => 'http://localhost:8080/api/v1',
    };

    return AppConfig(
      flavor: flavor,
      apiBaseUrl: customUrl.isNotEmpty ? customUrl : defaultUrl,
    );
  }
}
