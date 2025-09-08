



<div class="sidebar" id="sidebarMenu">
      <h5 class="p-3">Menu</h5>
      <a href="<?php echo base_url();?>admin/home" 
          class="<?= ($this->uri->segment(2) == 'home' ? 'active' : '') ?>">
          <i class="fa-solid fa-house me-2"></i> Dashboard
        </a>

        <a href="<?php echo base_url();?>admin/syarat" 
          class="<?= ($this->uri->segment(2) == 'syarat' ? 'active' : '') ?>">
          <i class="fa-regular fa-file-lines me-2"></i> Syarat
        </a>

        <a href="<?php echo base_url();?>admin/about" 
          class="<?= ($this->uri->segment(2) == 'about' ? 'active' : '') ?>">
          <i class="fa-solid fa-building-user me-2"></i> About
        </a>

        <a href="<?php echo base_url();?>admin/contact" 
          class="<?= ($this->uri->segment(2) == 'contact' ? 'active' : '') ?>">
          <i class="fa-solid fa-phone me-2"></i> Kontak
        </a>
    </div>