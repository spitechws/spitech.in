<!-- Service Enquiry Modal -->
<div id="servicesEnquiryModal" class="quick-popup" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); z-index: 100000; justify-content: center; align-items: center;">
  <div class="popup-content" style="background: #fff; border-radius: 20px; padding: 35px; max-width: 550px; width: 90%; position: relative; box-shadow: 0 20px 60px rgba(0,0,0,0.3); animation: popupSlide 0.3s ease-out;">
    <button onclick="closeServicesEnquiryModal()" class="popup-close-btn" style="position: absolute; top: 15px; right: 15px; width: 35px; height: 35px; background: #f8f9fa; border: none; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
      <i class="fa-solid fa-times" style="color: #0e3556;"></i>
    </button>
    <h3 style="text-align: center; color: #0e3556; font-size: 1.5rem; font-weight: 700; margin-bottom: 10px;">Service Enquiry</h3>
    <p style="text-align: center; color: #666; font-size: 0.9rem; margin-bottom: 25px;">Fill up the form below and we will get back to you shortly!</p>
    
    <form id="industryServiceEnquiryForm" onsubmit="submitIndustryServiceEnquiry(event)">
      <div class="mb-3">
        <label for="industryEnquiryName" class="form-label" style="color: #0e3556; font-weight: 600;">Full Name <span style="color: red;">*</span></label>
        <input type="text" class="form-control" id="industryEnquiryName" name="name" required style="border: 2px solid #e9ecef; padding: 12px; border-radius: 8px;">
      </div>
      
      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label for="industryEnquiryEmail" class="form-label" style="color: #0e3556; font-weight: 600;">Email Address <span style="color: red;">*</span></label>
          <input type="email" class="form-control" id="industryEnquiryEmail" name="email" required style="border: 2px solid #e9ecef; padding: 12px; border-radius: 8px;">
        </div>
        <div class="col-md-6">
          <label for="industryEnquiryPhone" class="form-label" style="color: #0e3556; font-weight: 600;">Phone Number <span style="color: red;">*</span></label>
          <input type="tel" class="form-control" id="industryEnquiryPhone" name="phone" required pattern="[0-9]{10}" placeholder="10 digit mobile number" style="border: 2px solid #e9ecef; padding: 12px; border-radius: 8px;">
        </div>
      </div>
      
      <div class="mb-3">
        <label for="industryEnquiryService" class="form-label" style="color: #0e3556; font-weight: 600;">Service Interested In</label>
        <input type="text" class="form-control" id="industryEnquiryService" name="service_name" placeholder="e.g., Web Development, Digital Marketing" style="border: 2px solid #e9ecef; padding: 12px; border-radius: 8px;">
      </div>
      
      <div class="mb-3">
        <label for="industryEnquiryMessage" class="form-label" style="color: #0e3556; font-weight: 600;">Your Message</label>
        <textarea class="form-control" id="industryEnquiryMessage" name="message" rows="4" placeholder="Tell us more about your requirements..." style="border: 2px solid #e9ecef; padding: 12px; border-radius: 8px; resize: vertical;"></textarea>
      </div>
      
      <button type="submit" class="btn btn-primary w-100" style="padding: 14px; font-weight: 600; font-size: 1rem; border-radius: 8px; background: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%); border: none;">
        <i class="fa-solid fa-paper-plane me-2"></i>Submit Enquiry
      </button>
    </form>
  </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
// Service Enquiry Modal Functions
function openServicesEnquiryModal() {
  const modal = document.getElementById('servicesEnquiryModal');
  if (modal) {
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
  }
}

function closeServicesEnquiryModal() {
  const modal = document.getElementById('servicesEnquiryModal');
  if (modal) {
    modal.style.display = 'none';
    document.body.style.overflow = '';
  }
}

// Close modal when clicking outside
window.onclick = function(event) {
  const modal = document.getElementById('servicesEnquiryModal');
  if (event.target === modal) {
    closeServicesEnquiryModal();
  }
}

// Form submission
function submitIndustryServiceEnquiry(event) {
  event.preventDefault();
  
  const form = event.target;
  const formData = new FormData(form);
  
  // Show loading state
  const submitBtn = form.querySelector('button[type="submit"]');
  const originalText = submitBtn.innerHTML;
  submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Submitting...';
  submitBtn.disabled = true;
  
  // Submit to backend
  fetch('<?php echo e(url("/submit-service-enquiry")); ?>', {
    method: 'POST',
    body: formData,
    headers: {
      'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
      'Accept': 'application/json',
    }
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      alert('Thank you! Your enquiry has been submitted successfully.');
      form.reset();
      closeServicesEnquiryModal();
    } else {
      alert('Something went wrong. Please try again.');
    }
  })
  .catch(error => {
    console.error('Error:', error);
    alert('Something went wrong. Please try again.');
  })
  .finally(() => {
    submitBtn.innerHTML = originalText;
    submitBtn.disabled = false;
  });
}

// Auto-open modal when button is clicked with data-bs-toggle
document.addEventListener('DOMContentLoaded', function() {
  const buttons = document.querySelectorAll('[data-bs-target="#servicesEnquiryModal"]');
  buttons.forEach(button => {
    button.addEventListener('click', function(e) {
      e.preventDefault();
      openServicesEnquiryModal();
    });
  });
});
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH /home/spitechw/public_html/spitech.digitechno.in/resources/views/frontend/partials/services-enquiry-modal.blade.php ENDPATH**/ ?>