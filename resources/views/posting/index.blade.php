<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <title>Job Posting Portal</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-base-200 text-base-content">
  <div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-center text-primary mb-6">Job Posting Portal</h1>

    <!-- Token Input Component -->
    @include('posting.components.token-input')

    <!-- Auth Message Component -->
    @include('posting.components.auth-banner')

    <!-- Top bar -->
    <div class="flex justify-end mb-6">
      <button class="btn btn-primary" onclick="openModal()">➕ Create Job</button>
    </div>

    <!-- Job Listings -->
    <section id="posting" class="space-y-4"></section>
  </div>

  <!-- Job Form Modal Component -->
  @include('posting.components.job-form')

  <script src="{{ asset('js/job-portal.js') }}"></script>
</body>
</html>