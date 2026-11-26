@php($openings = \App\Models\JobOpening::visible()->get())
<section class="{{ trim('s '.($data['background'] ?? '')) }}" id="{{ $data['anchor'] ?? 'openings' }}"><div class="wrap">@include('blocks._head')
<div class="split top-al">
<div>
@if($openings->isEmpty())<p class="empty">{{ $data['empty_text'] ?? __('No openings right now, but we are always glad to hear from good teachers. Send us your CV.') }}</p>@else
<div class="jobs">
@foreach($openings as $job)
<details class="job" @if($loop->first) open @endif><summary><span><b>{{ $job->t('title') }}</b><small>{{ $job->typeLabel() }}@if($job->t('experience')) · {{ $job->t('experience') }}@endif @if($job->location) · {{ $job->location }}@endif</small></span></summary><div class="rich">{!! $job->t('description') !!}</div>@if($job->show_until)<p class="job-close">{{ __('Apply by') }} {{ $job->show_until->translatedFormat('j M Y') }}</p>@endif<a class="btn dark" href="#apply" data-position="{{ $job->title }}">{{ __('Apply for this role') }}</a></details>
@endforeach
</div>
@endif
</div>
<div id="apply">
<form class="enq job-form" method="post" action="{{ route('careers.apply') }}" enctype="multipart/form-data">@csrf<h3>{{ $data['form_title'] ?? __('Apply now') }}</h3>@if(!empty($data['form_text']))<p class="form-intro">{{ $data['form_text'] }}</p>@endif
@if(session('application_sent'))<p class="thanks" role="status">{{ __('Thank you! We have received your application and will contact you if your profile matches.') }}</p>@endif
@if($errors->any())<div class="form-errors" role="alert"><b>{{ __('Please check the form:') }}</b><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="hp" aria-hidden="true"><label for="job-website">Leave this empty</label><input id="job-website" name="website" tabindex="-1" autocomplete="off"></div>
<label for="job-position">{{ __('Position') }}</label><select id="job-position" name="position" required>@foreach($openings as $job)<option value="{{ $job->title }}" @selected(old('position') === $job->title)>{{ $job->t('title') }}</option>@endforeach<option value="General application" @selected(old('position') === 'General application' || $openings->isEmpty())>{{ __('General application') }}</option></select>
<div class="two"><div><label for="job-name">{{ __('Full name') }}</label><input id="job-name" name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name"></div>
<div><label for="job-phone">{{ __('Mobile number') }}</label><input id="job-phone" name="phone" value="{{ old('phone') }}" type="tel" inputmode="numeric" maxlength="16" required autocomplete="tel" placeholder="{{ __('10-digit mobile number') }}"></div></div>
<div class="two"><div><label for="job-email">{{ __('Email (optional)') }}</label><input id="job-email" name="email" value="{{ old('email') }}" type="email" maxlength="190" autocomplete="email"></div>
<div><label for="job-exp">{{ __('Teaching experience') }}</label><input id="job-exp" name="experience" value="{{ old('experience') }}" maxlength="120" placeholder="{{ __('e.g. 3 years') }}"></div></div>
<label for="job-qual">{{ __('Qualification') }}</label><input id="job-qual" name="qualification" value="{{ old('qualification') }}" maxlength="190" placeholder="{{ __('e.g. M.Sc. Chemistry, B.Ed.') }}">
<label for="job-cv">{{ __('CV / resume (PDF or Word, up to 5 MB)') }}</label><input id="job-cv" name="resume" type="file" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
<label for="job-msg">{{ __('Anything else? (optional)') }}</label><textarea id="job-msg" name="message" rows="3" maxlength="2000">{{ old('message') }}</textarea>
<button class="btn gold" type="submit">{{ __('Send application') }}</button>
</form>
</div>
</div>
</div></section>
