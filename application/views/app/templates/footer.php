<!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
 
  <footer class="main-footer">
    <strong>Copyright &copy; <?php echo date("Y"); ?>-<?php echo date("Y" , strtotime("+1 year")); ?> 
    <a href="<?php echo WEB_URL; ?>" target="_BLANK"><?php echo APP_TITLE; ?></a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> <?php echo VERSION_NO; ?> | Managed by <a href="https://10xdigitals.com">10xdigitals</a>
    </div>
</footer>

</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<!-- overlayScrollbars -->
<script src="<?php echo base_url(); ?>includes/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo base_url(); ?>includes/dist/js/adminlte.js"></script>

<!-- AdminLTE for demo purposes -->
<script src="<?php echo base_url(); ?>includes/dist/js/demo.js"></script>
</body>
</html>
