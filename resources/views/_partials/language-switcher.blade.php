<form action="{{ route('locale.update') }}" method="POST">
  @csrf
  <label for="locale-switcher" class="visually-hidden">{{ __('Language') }}</label>
  <select id="locale-switcher" name="locale" class="form-select form-select-sm" aria-label="{{ __('Language') }}"
    onchange="this.form.submit()">
    <option value="en" @selected(app()->isLocale('en'))>English</option>
    <option value="ar" @selected(app()->isLocale('ar'))>العربية</option>
  </select>
</form>
