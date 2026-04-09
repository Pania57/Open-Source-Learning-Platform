    </div>
<?php 
// Close container only if it was opened (not home page)
if (!isset($view) || $view !== 'home.php'): 
?>
    </div>
<?php endif; ?>
</main>
<footer class="site-footer">
    <div class="container">
        <p>&copy; <?php echo date('Y'); ?> E-Learning Platform. All rights reserved.</p>
    </div>
</footer>
</body>
</html>


