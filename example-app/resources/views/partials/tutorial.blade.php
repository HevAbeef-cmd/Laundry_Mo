<!-- Interactive System Tutorial Overlay & Popover -->
<style>
    .tutorial-highlight-ring {
        position: fixed;
        z-index: 1060;
        pointer-events: none;
        border-radius: 0.6rem;
        border: 2px solid var(--brand-primary, #09090b);
        box-shadow: 0 0 0 9999px rgba(0, 0, 0, 0.58), 0 0 0 4px rgba(255, 255, 255, 0.25);
        transition: top 0.25s ease, left 0.25s ease, width 0.25s ease, height 0.25s ease;
        display: none;
    }

    .tutorial-popover {
        position: fixed;
        z-index: 1065;
        width: min(390px, calc(100vw - 24px));
        background-color: var(--bg-surface, #ffffff);
        color: var(--text-main, #09090b);
        border: 1px solid var(--border-strong, #a1a1aa);
        border-radius: 0.75rem;
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.28);
        padding: 1rem 1.1rem;
        display: none;
        transition: top 0.25s ease, left 0.25s ease;
    }

    .tutorial-backdrop-click {
        position: fixed;
        inset: 0;
        z-index: 1059;
        background: transparent;
        display: none;
    }

    .tutorial-step-badge {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        padding: 0.2rem 0.55rem;
        border-radius: 999px;
        background-color: var(--bg-surface-elevated, #f4f4f5);
        color: var(--text-muted, #52525b);
        border: 1px solid var(--border-subtle, #e4e4e7);
    }
</style>

<div id="tutorialBackdropClick" class="tutorial-backdrop-click" aria-hidden="true"></div>
<div id="tutorialHighlightRing" class="tutorial-highlight-ring" aria-hidden="true"></div>

<div id="tutorialPopover" class="tutorial-popover" role="dialog" aria-modal="true" aria-labelledby="tutorialStepTitle">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <span id="tutorialStepBadge" class="tutorial-step-badge">Step 1 of 9</span>
        <button type="button" class="btn-close" id="tutorialCloseX" aria-label="Cancel tutorial"></button>
    </div>

    <h6 id="tutorialStepTitle" class="fw-bold mb-1">Welcome to Laundry Man</h6>
    <p id="tutorialStepBody" class="small text-muted mb-3" style="line-height: 1.5;"></p>

    <div class="form-check mb-3 pt-2 border-top">
        <input class="form-check-input" type="checkbox" id="tutorialShowEveryTime" checked>
        <label class="form-check-label small" for="tutorialShowEveryTime">
            Open tutorial every time I open the system
        </label>
    </div>

    <div class="d-flex justify-content-between align-items-center gap-2">
        <button type="button" class="btn btn-sm btn-outline-danger" id="tutorialCancelBtn">
            <i class="bi bi-x-circle"></i> Cancel
        </button>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-secondary" id="tutorialPrevBtn">
                <i class="bi bi-arrow-left"></i> Back
            </button>
            <button type="button" class="btn btn-sm btn-primary" id="tutorialNextBtn">
                Next <i class="bi bi-arrow-right"></i>
            </button>
        </div>
    </div>
</div>

<script>
(function() {
    const isOrderCreatePage = window.location.pathname === '/orders/create';
    const STORAGE_KEY = isOrderCreatePage
        ? 'laundry_order_tutorial_show_on_open'
        : 'laundry_tutorial_show_on_open';

    const ORDER_CREATE_STEPS = [
        {
            selector: '#customerSearch',
            title: '1. Search Existing Customer',
            body: 'Start by typing the customer\'s name or phone number here to select an existing customer profile.'
        },
        {
            selector: '#btnOpenNewCustomerModal',
            title: '2. Or Register New Customer',
            body: 'First-time customer? Click "Register New" to create their profile and SMS consent right here without leaving the order form.'
        },
        {
            selector: '#dueScheduleGroup',
            title: '3. Pickup Schedule & Instructions',
            body: 'Pick the target pickup date, type the pickup time, and add any special washing instructions below it.'
        },
        {
            selector: '#servicesTable',
            title: '4. Enter Weights & Quantities',
            body: 'Input the scale weight (kg) or quantity for each laundry service. Line subtotals are calculated automatically.'
        },
        {
            selector: '#expressType',
            title: '5. Express Rush & Discounts',
            body: 'Apply an Express Rush surcharge (+20% or fixed amount) or a Senior Citizen / PWD / Promo discount if applicable.'
        },
        {
            selector: '#initialPayment',
            title: '6. Summary & Initial Downpayment',
            body: 'Review the total weight and grand total, enter an optional downpayment, and select the payment method (Cash, GCash, Maya, etc.).'
        },
        {
            selector: '#btnSubmitOrder',
            title: '7. Create Order & Print Receipt',
            body: 'Click here to save the order, generate the QR claim stub receipt, and trigger the automated SMS notification.'
        }
    ];

    const GLOBAL_STEPS = [
        {
            selector: '.navbar-brand',
            title: '1. Welcome & Home Navigation',
            body: 'Welcome to the Laundry Shop Management System! Click the shop name anytime to return to your Store Dashboard.'
        },
        {
            selector: 'section[aria-label="Operational Metrics"]',
            title: '2. Live Queue & Daily Metrics',
            body: 'Monitor Orders Today, In Progress washes, Ready for Pickup items, and Claimed orders at a glance.'
        },
        {
            selector: '.nav-cta-btn',
            title: '3. Create a New Laundry Order',
            body: 'Click "New Order" to select or register a customer, enter laundry weights or pieces, auto-compute fees and discounts, and record initial downpayments.'
        },
        {
            selector: '#navOrdersLink',
            title: '4. Orders & Quick Status Updates',
            body: 'View all orders, advance statuses in one click (Received → In Progress → Ready → Claimed), print QR claim stubs, and record balance payments.'
        },
        {
            selector: '#navCustomersLink',
            title: '5. Customer Directory',
            body: 'Manage customer profiles, view their order history and balances, and control SMS notification consent.'
        },
        {
            selector: '#navSmsLink',
            title: '6. Automated SMS Logs',
            body: 'Whenever an order status changes, an SMS is sent automatically. Check delivery status or resend failed messages here.'
        },
        {
            selector: '#navReportsLink',
            title: '7. Sales & Operational Reports',
            body: 'Open Daily Sales, Monthly Sales, Service Mix, Unpaid Balances, and SMS Usage reports to track shop performance.'
        },
        {
            selector: '#navAdminLink',
            title: '8. Admin & Shop Settings (Owner)',
            body: 'Configure service prices, manage staff accounts, set up your SMS gateway (TextBee/Semaphore), and review activity audit logs.'
        },
        {
            selector: '#navTrackerBtn',
            title: '9. Public Customer Tracker',
            body: 'Customers can scan the QR code on their claim stub receipt or enter their order number here to check laundry progress without logging in.'
        },
        {
            selector: '#themeToggleBtn',
            title: '10. Light / Dark Mode & Help',
            body: 'Switch between Light, Dark, or System themes anytime. You can also reopen this tutorial from the Help button or your profile menu.'
        }
    ];

    const ring = document.getElementById('tutorialHighlightRing');
    const popover = document.getElementById('tutorialPopover');
    const backdrop = document.getElementById('tutorialBackdropClick');
    const badgeEl = document.getElementById('tutorialStepBadge');
    const titleEl = document.getElementById('tutorialStepTitle');
    const bodyEl = document.getElementById('tutorialStepBody');
    const checkboxEl = document.getElementById('tutorialShowEveryTime');
    const prevBtn = document.getElementById('tutorialPrevBtn');
    const nextBtn = document.getElementById('tutorialNextBtn');
    const cancelBtn = document.getElementById('tutorialCancelBtn');
    const closeXBtn = document.getElementById('tutorialCloseX');

    let activeSteps = [];
    let currentIndex = 0;
    let isRunning = false;

    function isVisible(el) {
        if (!el) return false;
        const rect = el.getBoundingClientRect();
        const style = window.getComputedStyle(el);
        return style.display !== 'none' && style.visibility !== 'hidden' && rect.width > 0 && rect.height > 0;
    }

    function syncCheckboxFromStorage() {
        const saved = localStorage.getItem(STORAGE_KEY);
        checkboxEl.checked = saved === null ? true : saved === 'true';
    }

    function saveCheckboxPreference() {
        localStorage.setItem(STORAGE_KEY, checkboxEl.checked ? 'true' : 'false');
    }

    function positionStep() {
        if (!isRunning || !activeSteps.length) return;
        const step = activeSteps[currentIndex];
        const target = document.querySelector(step.selector);
        if (!target) return;

        const rect = target.getBoundingClientRect();
        const pad = 6;

        ring.style.display = 'block';
        ring.style.top = `${Math.max(4, rect.top - pad)}px`;
        ring.style.left = `${Math.max(4, rect.left - pad)}px`;
        ring.style.width = `${rect.width + pad * 2}px`;
        ring.style.height = `${rect.height + pad * 2}px`;

        popover.style.display = 'block';
        const popRect = popover.getBoundingClientRect();
        const vw = window.innerWidth;
        const vh = window.innerHeight;
        const gap = 14;

        if (vw < 576) {
            popover.style.left = '12px';
            popover.style.right = '12px';
            popover.style.width = 'auto';
            if (rect.top > vh * 0.45) {
                popover.style.top = '12px';
                popover.style.bottom = 'auto';
            } else {
                popover.style.top = 'auto';
                popover.style.bottom = '12px';
            }
            return;
        }

        popover.style.right = 'auto';
        popover.style.bottom = 'auto';
        popover.style.width = '';

        let top = rect.bottom + gap;
        if (top + popRect.height > vh - 12) {
            top = rect.top - popRect.height - gap;
        }
        if (top < 12) {
            top = Math.max(12, Math.min(vh - popRect.height - 12, rect.bottom + gap));
        }

        let left = rect.left;
        if (left + popRect.width > vw - 12) {
            left = vw - popRect.width - 12;
        }
        if (left < 12) {
            left = 12;
        }

        popover.style.top = `${top}px`;
        popover.style.left = `${left}px`;
    }

    function renderStep() {
        const step = activeSteps[currentIndex];
        const target = document.querySelector(step.selector);

        badgeEl.textContent = `Step ${currentIndex + 1} of ${activeSteps.length}`;
        titleEl.textContent = step.title;
        bodyEl.textContent = step.body;

        prevBtn.disabled = currentIndex === 0;
        if (currentIndex === activeSteps.length - 1) {
            nextBtn.innerHTML = '<i class="bi bi-check2-circle"></i> Finish';
        } else {
            nextBtn.innerHTML = 'Next <i class="bi bi-arrow-right"></i>';
        }

        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'nearest' });
        }
        requestAnimationFrame(positionStep);
    }

    function stopTutorial() {
        isRunning = false;
        saveCheckboxPreference();
        ring.style.display = 'none';
        popover.style.display = 'none';
        backdrop.style.display = 'none';
    }

    window.startSystemTutorial = function() {
        // Expand mobile navbar if collapsed so nav targets are visible
        const navbarCollapse = document.getElementById('mainNavbar');
        if (navbarCollapse && !navbarCollapse.classList.contains('show') && window.innerWidth < 992) {
            if (typeof bootstrap !== 'undefined' && bootstrap.Collapse) {
                bootstrap.Collapse.getOrCreateInstance(navbarCollapse).show();
            }
        }

        const stepsSource = isOrderCreatePage ? ORDER_CREATE_STEPS : GLOBAL_STEPS;
        activeSteps = stepsSource.filter(step => isVisible(document.querySelector(step.selector)));
        if (!activeSteps.length) return;

        syncCheckboxFromStorage();
        currentIndex = 0;
        isRunning = true;
        backdrop.style.display = 'block';
        renderStep();
    };

    prevBtn.addEventListener('click', function() {
        if (currentIndex > 0) {
            currentIndex--;
            renderStep();
        }
    });

    nextBtn.addEventListener('click', function() {
        if (currentIndex < activeSteps.length - 1) {
            currentIndex++;
            renderStep();
        } else {
            stopTutorial();
        }
    });

    cancelBtn.addEventListener('click', stopTutorial);
    closeXBtn.addEventListener('click', stopTutorial);
    checkboxEl.addEventListener('change', saveCheckboxPreference);

    document.addEventListener('keydown', function(e) {
        if (isRunning && e.key === 'Escape') {
            stopTutorial();
        }
    });

    window.addEventListener('resize', positionStep);
    window.addEventListener('scroll', positionStep, true);

    // Auto-start on Dashboard or Add Order page when preference is enabled (default: true on first visit)
    document.addEventListener('DOMContentLoaded', function() {
        const saved = localStorage.getItem(STORAGE_KEY);
        const shouldAutoOpen = saved === null ? true : saved === 'true';
        const isDashboard = window.location.pathname === '/dashboard' || window.location.pathname === '/';

        if (shouldAutoOpen && (isDashboard || isOrderCreatePage)) {
            setTimeout(function() {
                window.startSystemTutorial();
            }, 350);
        }
    });
})();
</script>

