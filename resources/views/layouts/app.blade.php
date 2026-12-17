<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    
    @include('layouts.seo')
	
    @include('layouts.style')
</head>
<body>
    <!-- READING POSITION INDICATOR -->
    <progress value="0" id="eskimo-progress-bar">
        <span class="eskimo-progress-container">
            <span class="eskimo-progress-bar"></span>
        </span>
    </progress>
    <!-- SITE WRAPPER -->
    <div id="eskimo-site-wrapper">
        <!-- MAIN CONTAINER -->
        <main id="eskimo-main-container">
            <div class="container">
                <!-- SIDEBAR -->
                @include('layouts.header')
                <!-- TOP ICONS -->
                <ul class="eskimo-top-icons">
                    <li id="eskimo-panel-icon">
                        <a href="#eskimo-panel" class="eskimo-panel-open"><i class="fa fa-bars"></i></a>
                    </li>
                    <li id="eskimo-search-icon">
                        <a id="eskimo-open-search" href="#"><i class="fa fa-search"></i></a>
                    </li>
                </ul>

                @yield('content')
            </div>
        </main>
        <!-- FOOTER -->
        @include('layouts.footer')
    </div>
    <!-- GO TO TOP BUTTON -->
    <a id="eskimo-gototop" href="#"><i class="fa fa-chevron-up"></i></a>
    <!-- SLIDE PANEL OVERLAY -->
    <div id="eskimo-overlay"></div>
    <!-- SLIDE PANEL -->
    @include('layouts.sidebar')
    <!-- FULLSCREEN SEARCH -->
    <div id="eskimo-fullscreen-search">
        <div id="eskimo-fullscreen-search-content">
            <a href="#" id="eskimo-close-search" title="Close Search (Esc)"><i class="fa fa-times"></i></a>
            <form role="search" method="GET" action="{{ route('search.posts') }}" class="eskimo-lg-form eskimo-advanced-search-form" id="fullscreen-search-form">
                <h2 class="search-headline text-center mb-3">Search Wisherpro</h2>

                <!-- Content Type Selector Pills -->
                <div class="search-type-selector mb-3 text-center">
                    <input type="hidden" name="type" id="fullscreen-search-type" value="{{ request('type', 'all') }}" />
                    <div class="search-type-pills">
                        <button type="button" class="type-pill-btn {{ request('type', 'all') === 'all' ? 'active' : '' }}" data-type="all">
                            <i class="fa fa-th-large"></i> <span>All</span>
                        </button>
                        <button type="button" class="type-pill-btn {{ request('type') === 'posts' ? 'active' : '' }}" data-type="posts">
                            <i class="fa fa-file-text-o"></i> <span>Posts &amp; Quotes</span>
                        </button>
                        <button type="button" class="type-pill-btn {{ request('type') === 'galleries' ? 'active' : '' }}" data-type="galleries">
                            <i class="fa fa-picture-o"></i> <span>Galleries</span>
                        </button>
                        <button type="button" class="type-pill-btn {{ request('type') === 'videos' ? 'active' : '' }}" data-type="videos">
                            <i class="fa fa-play-circle-o"></i> <span>Videos</span>
                        </button>
                    </div>
                </div>

                <!-- Search Input Group -->
                <div class="search-bar-container">
                    <div class="input-group search-input-group">
                        <input type="text"
                               class="form-control form-control-lg search-main-input"
                               id="fullscreen-search-input"
                               placeholder="Type to search..."
                               name="search"
                               value="{{ request('search') }}"
                               autocomplete="off"
                               required />
                        <button type="button" id="search-clear-input" class="search-clear-btn" title="Clear input" style="display: {{ request('search') ? 'block' : 'none' }};">&times;</button>
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-search-submit">
                                <i class="fa fa-search"></i>
                                <span>Search</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="search-helper-hint text-center mt-3">
                    <small class="text-muted"><kbd>ESC</kbd> to close &bull; <kbd>Enter</kbd> to search</small>
                </div>
            </form>
        </div>
    </div>

    <!-- Search Modal Lightweight Styles -->
    <style>
    #eskimo-fullscreen-search {
        background-color: rgba(248, 249, 250, 0.98) !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
    }

    #eskimo-close-search {
        border-radius: 0 !important;
        width: 46px;
        height: 46px;
        line-height: 46px;
    }

    .eskimo-advanced-search-form {
        max-width: 760px !important;
        width: 100%;
        padding: 20px;
    }

    .search-headline {
        font-size: 26px;
        font-weight: 800;
        color: #212529;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .search-type-pills {
        display: inline-flex;
        background: #ffffff;
        padding: 0;
        border-radius: 0 !important;
        border: 2px solid #212529;
        flex-wrap: wrap;
        justify-content: center;
    }

    .type-pill-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 16px;
        border-radius: 0 !important;
        border: none;
        border-right: 1px solid #e9ecef;
        background: transparent;
        color: #495057;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        cursor: pointer;
    }

    .type-pill-btn:last-child {
        border-right: none;
    }

    .type-pill-btn:hover {
        background: #f1f3f5;
        color: #111;
    }

    .type-pill-btn.active {
        background: #212529 !important;
        color: #ffffff !important;
    }

    .search-input-group {
        border-radius: 0 !important;
        overflow: hidden;
        background: #fff;
        border: 2px solid #212529;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08) !important;
    }

    .search-input-group:focus-within {
        border-color: #51cbce;
    }

    .search-main-input {
        border: none !important;
        border-radius: 0 !important;
        background: transparent !important;
        font-size: 17px !important;
        font-weight: 500;
        color: #212529 !important;
        height: 58px !important;
        padding: 10px 18px !important;
        box-shadow: none !important;
    }

    .search-main-input::placeholder {
        color: #adb5bd;
        font-weight: 400;
    }

    .search-clear-btn {
        background: transparent;
        border: none;
        border-radius: 0 !important;
        color: #adb5bd;
        font-size: 24px;
        line-height: 1;
        padding: 0 14px;
        cursor: pointer;
    }

    .search-clear-btn:hover {
        color: #212529;
    }

    .btn-search-submit {
        background: #212529;
        color: #fff;
        border: none;
        border-radius: 0 !important;
        padding: 0 28px;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        height: 100%;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-search-submit:hover {
        background: #51cbce;
        color: #fff;
    }

    .search-helper-hint kbd {
        background: #212529;
        color: #ffffff;
        font-size: 11px;
        padding: 3px 7px;
        border-radius: 0 !important;
        border: none;
    }

    @media (max-width: 768px) {
        .search-headline {
            font-size: 20px;
        }
        .search-type-pills {
            width: 100%;
        }
        .type-pill-btn {
            padding: 8px 10px;
            font-size: 11px;
            flex: 1 1 auto;
            justify-content: center;
        }
        .search-main-input {
            height: 50px !important;
            font-size: 15px !important;
        }
        .btn-search-submit {
            padding: 0 16px;
        }
        .btn-search-submit span {
            display: none;
        }
    }
    </style>

    <!-- Search Modal Interactive JS -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('fullscreen-search-input');
        const searchTypeInput = document.getElementById('fullscreen-search-type');
        const clearBtn = document.getElementById('search-clear-input');
        const typePills = document.querySelectorAll('.type-pill-btn');
        const searchModal = document.getElementById('eskimo-fullscreen-search');

        const placeholders = {
            'all': 'Search across all collections...',
            'posts': 'Search posts, quotes, and topics...',
            'blogs': 'Search blog articles and guides...',
            'galleries': 'Search photo galleries and collections...',
            'videos': 'Search video clips and stories...'
        };

        typePills.forEach(pill => {
            pill.addEventListener('click', function (e) {
                e.preventDefault();
                typePills.forEach(p => p.classList.remove('active'));
                this.classList.add('active');

                const chosenType = this.getAttribute('data-type') || 'all';
                if (searchTypeInput) searchTypeInput.value = chosenType;
                if (searchInput) {
                    if (placeholders[chosenType]) searchInput.placeholder = placeholders[chosenType];
                    searchInput.focus();
                }
            });
        });

        if (searchInput && clearBtn) {
            searchInput.addEventListener('input', function () {
                clearBtn.style.display = this.value.length > 0 ? 'block' : 'none';
            });

            clearBtn.addEventListener('click', function () {
                searchInput.value = '';
                clearBtn.style.display = 'none';
                searchInput.focus();
            });
        }

        if (searchModal) {
            searchModal.addEventListener('click', function (e) {
                if (e.target === searchModal || e.target.id === 'eskimo-fullscreen-search-content') {
                    searchModal.style.display = 'none';
                }
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && searchModal && searchModal.style.display !== 'none') {
                searchModal.style.display = 'none';
            }
        });
    });
    </script>
    <!-- JS FILES -->

    @include('layouts.script')
    @yield('scripts')
</body>
</html>