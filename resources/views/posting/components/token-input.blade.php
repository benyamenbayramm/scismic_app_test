{{-- resources/views/jobs/components/token-input.blade.php --}}
<div class="card bg-base-100 shadow-md mb-6">
  <div class="card-body">
    <h2 class="card-title text-sm">Authentication</h2>

    <div class="alert alert-info mb-4">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-6 h-6">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      <div class="text-xs">
        <p class="font-semibold">Quick Demo Login</p>
        <p>This will:</p>
        <ol class="list-decimal list-inside ml-2 mt-1">
          <li>Create a demo user account</li>
          <li>Generate an access token</li>
          <li>Save it automatically to your browser</li>
        </ol>
      </div>
    </div>

    <div class="flex gap-2">
      <button class="btn btn-primary flex-1" onclick="quickLogin()">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
        </svg>
        Quick Demo Login
      </button>

      <button id="logoutBtn" class="btn btn-outline btn-error flex-1 hidden" onclick="logout()">
        Logout
      </button>
    </div>

    <p class="text-xs mt-3">
      <span id="tokenStatus" class="font-semibold">Status: Not authenticated</span>
    </p>
  </div>
</div>
