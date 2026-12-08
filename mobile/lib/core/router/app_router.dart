import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';

import '../../features/announcements/presentation/announcements_screen.dart';
import '../../features/auth/presentation/login_screen.dart';
import '../../features/complaints/presentation/complaints_screen.dart';
import '../../features/finance/presentation/finance_screen.dart';
import '../../features/home/presentation/home_screen.dart';
import '../../features/letters/presentation/letters_screen.dart';
import '../../features/letters/presentation/verify_letter_screen.dart';
import '../../features/security/presentation/security_screen.dart';

final appRouter = GoRouter(
  initialLocation: '/login',
  routes: [
    GoRoute(
      path: '/login',
      builder: (BuildContext context, GoRouterState state) =>
          const LoginScreen(),
    ),
    GoRoute(
      path: '/home',
      builder: (BuildContext context, GoRouterState state) =>
          const HomeScreen(),
    ),
    GoRoute(
      path: '/letters',
      builder: (BuildContext context, GoRouterState state) =>
          const LettersScreen(),
    ),
    GoRoute(
      path: '/finance',
      builder: (BuildContext context, GoRouterState state) =>
          const FinanceScreen(),
    ),
    GoRoute(
      path: '/announcements',
      builder: (BuildContext context, GoRouterState state) =>
          const AnnouncementsScreen(),
    ),
    GoRoute(
      path: '/complaints',
      builder: (BuildContext context, GoRouterState state) =>
          const ComplaintsScreen(),
    ),
    GoRoute(
      path: '/verify',
      builder: (BuildContext context, GoRouterState state) =>
          const VerifyLetterScreen(),
    ),
    GoRoute(
      path: '/security',
      builder: (BuildContext context, GoRouterState state) =>
          const SecurityScreen(),
    ),
  ],
);
