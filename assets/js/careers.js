/**
 * script.js — Careers Page JavaScript
 * Requires: jQuery 3.x + Bootstrap 5
 */

$(function () {
  /* =========================================================
       WHY WORK WITH US — Card Slider
       On desktop: shows 3 cards.
       On tablet/mobile: Bootstrap handles stacking via CSS.
       ========================================================= */
  var whySwiper = new Swiper(".careers-why-cards-wrapper", {
    loop: true,
    speed: 1000,
    grabCursor: true,
    slidesPerView: 1,
    spaceBetween: 16,
    navigation: {
      nextEl: "#whyNext",
      prevEl: "#whyPrev",
    },
    breakpoints: {
      992: {
        slidesPerView: 3,
        spaceBetween: 16,
      },
    },
  });

  /* =========================================================
       SEARCH JOBS — Live keyword filter
       ========================================================= */
  function filterJobs() {
    var query = $("#jobSearchInput").val().toLowerCase().trim();
    $(".job-card").each(function () {
      var title = $(this).find(".job-card-title").text().toLowerCase();
      var desc = $(this).find(".job-card-desc").text().toLowerCase();
      if (
        query === "" ||
        title.indexOf(query) !== -1 ||
        desc.indexOf(query) !== -1
      ) {
        $(this).show();
      } else {
        $(this).hide();
      }
    });
  }

  $("#jobSearchBtn").on("click", filterJobs);
  $("#jobSearchInput").on("keypress", function (e) {
    if (e.which === 13) filterJobs();
  });

  /* =========================================================
       SEARCH JOBS — Sort order
       ========================================================= */
  $("#jobSortSelect").on("change", function () {
    var sortVal = $(this).val();
    var $listings = $(".careers-listings");
    var $cards = $listings.find(".job-card").toArray();

    $cards.sort(function (a, b) {
      var titleA = $(a).find(".job-card-title").text().trim();
      var titleB = $(b).find(".job-card-title").text().trim();
      if (sortVal === "Newest") return -1;
      if (sortVal === "Oldest") return 1;
      return titleA.localeCompare(titleB);
    });

    var $pagination = $listings.find(".careers-pagination").detach();
    $listings.find(".job-card").remove();
    $.each($cards, function (i, card) {
      $listings.prepend(card);
    });
    $listings.append($pagination);
  });

  /* =========================================================
       PAGINATION — Active state
       ========================================================= */
  $(document).on("click", ".pagination-item", function (e) {
    e.preventDefault();
    $(".pagination-item").removeClass("pagination-item--active");
    $(this).addClass("pagination-item--active");
  });



  /* =========================================================
       GET NOTIFIED — Email validation
       ========================================================= */
  $(".btn-create-alert").on("click", function (e) {
    e.preventDefault();
    var email = $("#notifyEmail").val().trim();
    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!email) {
      alert("Please enter your email address.");
      return;
    }
    if (!emailRegex.test(email)) {
      alert("Please enter a valid email address.");
      return;
    }

    var $btn = $(this);
    $btn.text("Alert Created!");
    setTimeout(function () {
      $btn.html("Create job alert &nbsp;&#8594;");
      $("#notifyEmail").val("");
    }, 2500);
  });

  /* =========================================================
       RESUME UPLOAD — CTA trigger
       ========================================================= */
  $(".btn-sidebar-resume").on("click", function () {
    var $fileInput = $(
      '<input type="file" accept=".pdf,.doc,.docx" style="display:none">',
    );
    $("body").append($fileInput);
    $fileInput.trigger("click");
    $fileInput.on("change", function () {
      var fileName = $(this).val().split("\\").pop();
      if (fileName) {
        $(".btn-sidebar-resume").text(
          "Uploaded: " + fileName.substring(0, 22) + "...",
        );
      }
      $fileInput.remove();
    });
  });
});

    // Capture Job Title on clicking Apply Now
    $('.btn-apply-now').on('click', function() {
        var jobTitle = $(this).closest('.job-card').find('.job-card-title').text().trim();
        $('#applyJobTitle').val(jobTitle);
        // Optional: Update modal title dynamically
        $('#applyModalLabel').text('Apply Now: ' + jobTitle);
    });

    // Apply Now Modal Form Submission
    $('#applyForm').on('submit', function (e) {
        e.preventDefault();

        var $form = $(this);
        var $btn = $('#btnSubmitApply');
        var $loader = $('#applyLoader');
        var $btnText = $('#applyBtnText');
        var $msg = $('#applyMessage');
        var $icon = $('#applyBtnIcon');

        // Show loader
        $btn.prop('disabled', true);
        $loader.removeClass('d-none');
        $icon.addClass('d-none');
        $btnText.text('Sending...');
        $msg.slideUp();

        var formData = new FormData(this);

        $.ajax({
            url: '/api/apply.php', // absolute path to ensure it resolves
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                var res = JSON.parse(response);
                if (res.status === 'success') {
                    $msg.removeClass('text-danger').addClass('text-success').text(res.message).slideDown();
                    $form[0].reset();
                    
                    // Close the modal after 3 seconds on success
                    setTimeout(function() {
                        var applyModal = bootstrap.Modal.getInstance(document.getElementById('applyModal'));
                        if (applyModal) {
                            applyModal.hide();
                        }
                        $msg.slideUp(); // Also hide the success message for future opens
                        $('#applyModalLabel').text('Apply Now'); // Reset modal title
                    }, 3000);
                } else {
                    $msg.removeClass('text-success').addClass('text-danger').text(res.message).slideDown();
                }
            },
            error: function () {
                $msg.removeClass('text-success').addClass('text-danger').text('An error occurred. Please try again later.').slideDown();
            },
            complete: function () {
                // Hide loader
                $btn.prop('disabled', false);
                $loader.addClass('d-none');
                $icon.removeClass('d-none');
                $btnText.text('Submit Application');
            }
        });
    });
