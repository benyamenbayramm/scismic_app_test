{{-- resources/views/jobs/components/job-form.blade.php --}}
<dialog id="jobModal" class="modal">
  <form id="jobForm" class="modal-box bg-base-100">
    <h3 id="modalTitle" class="font-bold text-lg text-primary mb-4">Create Job</h3>
    <input type="hidden" name="id" />

    <div class="form-control mb-3">
      <label class="font-semibold mb-2 block">Job Title</label>
      <input type="text" name="title" placeholder="Job Title" class="input input-bordered" required />
    </div>

    <div class="form-control mb-3">
      <label class="font-semibold mb-2 block">Company</label>
      <input type="text" name="company" placeholder="Company" class="input input-bordered" required />
    </div>

    <div class="form-control mb-3">
      <label class="font-semibold mb-2 block">Location</label>
      <input type="text" name="location" placeholder="Location" class="input input-bordered" />
    </div>

    <div class="form-control mb-3">
      <label class="font-semibold mb-2 block">Type</label>
      <select name="type" class="select select-bordered" required>
        <option value="">Select Type</option>
        <option>full-time</option>
        <option>part-time</option>
        <option>contract</option>
        <option>internship</option>
      </select>
    </div>

    <div class="grid grid-cols-2 gap-4 mb-3">
      <div class="form-control">
        <label class="font-semibold mb-2 block">Salary Min</label>
        <input type="number" name="salary_min" step="0.01" placeholder="Min Salary" class="input input-bordered" />
      </div>
      <div class="form-control">
        <label class="font-semibold mb-2 block">Salary Max</label>
        <input type="number" name="salary_max" step="0.01" placeholder="Max Salary" class="input input-bordered" />
      </div>
    </div>

    <div class="form-control mb-3">
      <label class="font-semibold mb-2 block">Description</label>
      <textarea name="description" placeholder="Job Description" class="textarea textarea-bordered h-24"></textarea>
    </div>

    <div class="form-control mb-4">
      <label class="font-semibold mb-2 block">Active</label>
      <input type="checkbox" name="is_active" class="toggle toggle-primary" checked />
    </div>

    <div class="modal-action">
      <button type="submit" class="btn btn-primary">Save</button>
      <button type="button" class="btn btn-ghost" onclick="closeModal()">Cancel</button>
    </div>
  </form>
</dialog>