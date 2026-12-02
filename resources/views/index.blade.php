@extends('layouts.main')
@section('content')
    @php($projectsPerPage = 6)

    <!-- HERO -->
    <section class="hero" id="home">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 col-12">
                    <span class="status-pill">
                        <span class="status-dot"></span>
                        Welcome to my portfolio
                    </span>

                    <h1 class="hero-title">{{ $homeSection->title }}</h1>

                    <div class="hero-desc">{!! $homeSection->short_description !!}</div>

                    <div class="hero-actions">
                        <a href="#project" class="btn-pf btn-pf-primary">
                            View Projects <i class="uil uil-arrow-right"></i>
                        </a>
                        <a href="#contact" class="btn-pf btn-pf-outline">
                            <i class="uil uil-envelope"></i> Get in Touch
                        </a>
                    </div>

                    @include('partials.social-links', ['class' => 'hero-social'])
                </div>

                <div class="col-lg-5 col-12">
                    <div class="hero-visual">
                        @if ($homeSection->hero_image && Storage::disk('public')->exists($homeSection->hero_image))
                            <img src="{{ asset('storage/' . ltrim($homeSection->hero_image, '/')) }}"
                                alt="{{ $homeSection->title }}">
                        @else
                            @include('partials.illustrations.hero')
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="section section-alt" id="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 col-12">
                    <figure class="portrait reveal">
                        <span class="portrait-outline" aria-hidden="true"></span>
                        <span class="portrait-dots" aria-hidden="true"></span>
                        <span class="portrait-arch" aria-hidden="true"></span>
                        <img src="{{ asset('storage/' . ltrim($aboutSection->about_image, '/')) }}"
                            class="portrait-img" alt="Portrait of {{ config('seo.name') }}" loading="lazy">

                        <span class="portrait-badge portrait-badge-top">
                            <span class="portrait-badge-icon"><i class="uil uil-laptop"></i></span>
                            <span>
                                <strong>{{ config('seo.job_title') }}</strong>
                                <small>Laravel &amp; PHP</small>
                            </span>
                        </span>
                        <span class="portrait-badge portrait-badge-bottom">
                            <span class="portrait-badge-icon is-green"><i class="uil uil-map-marker"></i></span>
                            <span>
                                <strong>Indonesia</strong>
                                <small>Based in</small>
                            </span>
                        </span>
                    </figure>
                </div>

                <div class="col-lg-6 offset-lg-1 col-12 reveal">
                    <div class="section-head text-left mb-4">
                        <span class="eyebrow">About Me</span>
                        <h2 class="section-title">A little bit about who I am</h2>
                    </div>

                    <div class="about-body">{!! $aboutSection->description !!}</div>

                    <div class="about-actions">
                        <a href="{{ asset('storage/' . $aboutSection->cv) }}" class="btn-pf btn-pf-primary"
                            target="_blank" rel="noopener">
                            <i class="uil uil-file-download-alt"></i> Download Resume
                        </a>
                        <a href="#contact" class="btn-pf btn-pf-outline">Send Message</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- EXPERIENCE -->
    <section class="section" id="experience">
        <div class="container">
            <div class="section-head reveal">
                <span class="eyebrow">Experience</span>
                <h2 class="section-title">Where I've worked</h2>
                <p class="section-lead">A timeline of the roles and teams that have shaped how I build software.</p>
            </div>

            <div class="timeline">
                @foreach ($experiences as $experience)
                    <div class="timeline-item reveal">
                        <span class="timeline-dot"></span>
                        <article class="timeline-card">
                            <div class="timeline-head">
                                <div>
                                    <h3 class="timeline-role">{{ $experience->job_title }}</h3>
                                    <div class="timeline-company">{{ $experience->company }}</div>
                                </div>
                                <span class="timeline-date {{ $experience->is_current ? 'is-current' : '' }}">
                                    {{ \Carbon\Carbon::parse($experience->start_date)->format('M Y') }}
                                    &ndash;
                                    @if ($experience->is_current)
                                        Present
                                    @else
                                        {{ \Carbon\Carbon::parse($experience->end_date)->format('M Y') }}
                                    @endif
                                </span>
                            </div>
                            @if ($experience->summary)
                                <div class="timeline-summary">{!! $experience->summary !!}</div>
                            @endif
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- PROJECTS -->
    <section class="section section-alt" id="project">
        <div class="container">
            <div class="section-head reveal">
                <span class="eyebrow">Projects</span>
                <h2 class="section-title">Selected work</h2>
                <p class="section-lead">Web applications I have designed and developed.</p>
            </div>

            <div class="row" id="projectContainer">
                @foreach ($projects as $project)
                    <div class="col-lg-4 col-md-6 col-12 mb-4 project-col {{ $loop->index >= $projectsPerPage ? 'is-hidden' : 'reveal' }}">
                        <article class="project-card">
                            <div class="project-thumb">
                                <img src="{{ asset('storage/' . $project->featured_image) }}"
                                    alt="{{ $project->project_name }}" loading="lazy">
                            </div>
                            <div class="project-body">
                                <h3 class="project-title">{{ $project->project_name }}</h3>
                                <div class="project-actions">
                                    <button type="button" class="btn-pf btn-pf-primary btn-pf-sm js-project-detail"
                                        data-id="{{ $project->id }}">
                                        Details
                                    </button>
                                    @if ($project->url_preview)
                                        <a href="{{ $project->url_preview }}" target="_blank" rel="noopener"
                                            class="btn-pf btn-pf-outline btn-pf-sm">
                                            Live Preview <i class="uil uil-external-link-alt"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            @if ($projects->count() > $projectsPerPage)
                <div class="projects-more">
                    <button type="button" id="loadMoreBtn" class="btn-pf btn-pf-outline">
                        Load More <i class="uil uil-angle-down"></i>
                    </button>
                </div>
            @endif
        </div>
    </section>

    <!-- Project detail modal -->
    <div class="modal fade" id="projectModal" tabindex="-1" aria-labelledby="projectModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="projectModalLabel">Loading...</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body"></div>
            </div>
        </div>
    </div>

    <!-- SKILLS -->
    <section class="section" id="skills">
        <div class="container">
            <div class="section-head reveal">
                <span class="eyebrow">Skills</span>
                <h2 class="section-title">Languages I build with</h2>
                <p class="section-lead">The programming languages and frameworks I use to develop web applications.</p>
            </div>

            <div class="row">
                @foreach ($skills as $skill)
                    <div class="col-md-6 col-12 mb-4 reveal">
                        <div class="skill-card">
                            <div class="skill-icon">
                                <img src="{{ asset('storage/' . $skill->skill_logo) }}" alt="{{ $skill->skill_name }}"
                                    loading="lazy">
                            </div>
                            <div>
                                <h3 class="skill-name">{{ $skill->skill_name }}</h3>
                                <div class="skill-desc">{!! $skill->skill_description !!}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($tools->isNotEmpty())
                <div class="tools-block reveal">
                    <h3 class="tools-title">Tools I work with</h3>
                    <div class="tools-grid">
                        @foreach ($tools as $tool)
                            <span class="tool-chip">
                                <span class="tool-icon">
                                    <img src="{{ asset('storage/' . $tool->tool_logo) }}" alt="" loading="lazy">
                                </span>
                                {{ $tool->tool_name }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- CONTACT -->
    <section class="section section-alt" id="contact">
        <div class="container">
            <div class="contact-wrap reveal">
                <div class="row no-gutters">
                    <div class="col-lg-5 col-12">
                        <div class="contact-intro">
                            <span class="eyebrow">Contact</span>
                            <h2>Interested in working together?</h2>
                            <p>Have a project in mind or just want to say hello? Send me a message and I'll get back to
                                you as soon as possible.</p>
                            @include('partials.social-links', ['class' => 'social-links-inverse'])
                            <img src="/assets/images/undraw_online-test_20lm.svg" class="contact-intro-img" alt="">
                        </div>
                    </div>

                    <div class="col-lg-7 col-12">
                        <form id="contact-form" class="contact-form" novalidate>
                            @csrf
                            <div class="row">
                                <div class="col-md-6 col-12 form-field">
                                    <label class="form-label" for="name">Name</label>
                                    <input type="text" class="form-input" name="name" placeholder="Your name"
                                        id="name" autocomplete="name" required>
                                </div>
                                <div class="col-md-6 col-12 form-field">
                                    <label class="form-label" for="email">Email</label>
                                    <input type="email" class="form-input" name="email" placeholder="you@example.com"
                                        id="email" autocomplete="email" required>
                                </div>
                                <div class="col-12 form-field">
                                    <label class="form-label" for="message">Message</label>
                                    <textarea name="message" rows="6" class="form-input" id="message" placeholder="Tell me about your project..."
                                        required></textarea>
                                </div>
                                <div class="col-12 form-submit">
                                    <button type="submit" class="btn-pf btn-pf-primary" id="send">
                                        <span class="js-send-label">Send Message</span> <i class="uil uil-message"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function($) {
            // Project detail modal
            var $modal = $('#projectModal');

            $(document).on('click', '.js-project-detail', function() {
                var projectId = $(this).data('id');

                $modal.find('.modal-title').text('Loading...');
                $modal.find('.modal-body').html(
                    '<div class="modal-loading"><div class="spinner-border" role="status"><span class="sr-only">Loading...</span></div></div>'
                );
                $modal.modal('show');

                $.ajax({
                    url: '/projects/' + projectId,
                    method: 'GET',
                    success: function(data) {
                        $modal.find('.modal-title').text(data.project_name);

                        var $img = $('<img class="project-detail-img">')
                            .attr('src', '/storage/' + data.featured_image)
                            .attr('alt', data.project_name);
                        var $desc = $('<div class="project-detail-desc"></div>').html(data.project_description);

                        var $row = $('<div class="row"></div>')
                            .append($('<div class="col-md-5"></div>').append($img))
                            .append($('<div class="col-md-7"></div>').append($desc));

                        if (data.url_preview) {
                            $desc.append(
                                $('<a class="btn-pf btn-pf-primary btn-pf-sm mt-3" target="_blank" rel="noopener"></a>')
                                .attr('href', data.url_preview)
                                .html('Live Preview <i class="uil uil-external-link-alt"></i>')
                            );
                        }

                        $modal.find('.modal-body').empty().append($row);
                    },
                    error: function() {
                        $modal.find('.modal-title').text('Error');
                        $modal.find('.modal-body').html('<p>Could not load project details.</p>');
                    }
                });
            });

            // Load more projects
            var perPage = {{ $projectsPerPage }};
            $('#loadMoreBtn').on('click', function() {
                var $hidden = $('#projectContainer .project-col.is-hidden');
                $hidden.slice(0, perPage).removeClass('is-hidden');
                if ($hidden.length <= perPage) {
                    $(this).parent().hide();
                }
            });

            // Contact form
            $('#contact-form').on('submit', function(e) {
                e.preventDefault();

                var $sendBtn = $('#send');
                var $label = $sendBtn.find('.js-send-label');
                if ($sendBtn.prop('disabled')) {
                    return;
                }

                $sendBtn.prop('disabled', true);
                $label.text('Sending...');

                $.ajax({
                    url: '/send-email',
                    type: 'POST',
                    data: {
                        _token: $("input[name='_token']").val(),
                        name: $('#name').val(),
                        email: $('#email').val(),
                        message: $('#message').val(),
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: response.message,
                            showConfirmButton: true,
                            timer: 3000,
                        });
                        $('#contact-form')[0].reset();
                    },
                    error: function(error) {
                        var errors = error.responseJSON || {};
                        var errorMessage = '';

                        ['name', 'email', 'message'].forEach(function(field) {
                            if (Array.isArray(errors[field])) {
                                errorMessage += '<p>' + $('<div>').text(errors[field][0]).html() + '</p>';
                            }
                        });

                        if (!errorMessage) {
                            errorMessage = '<p>' + $('<div>').text(errors.message || 'Something went wrong. Please try again.').html() + '</p>';
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Could not send message',
                            html: errorMessage,
                            timer: 5000,
                            showConfirmButton: true,
                        });
                    },
                    complete: function() {
                        $sendBtn.prop('disabled', false);
                        $label.text('Send Message');
                    }
                });
            });
        })(jQuery);
    </script>
@endpush
