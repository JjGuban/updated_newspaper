<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}
?>
<?php include 'includes/navbar.php'; ?>

<?php
$notificationObj = new Notification();
$notifications = $notificationObj->getAllNotifications($_SESSION['user_id']);
$notificationObj->markAllAsRead($_SESSION['user_id']);

$editRequestObj = new EditRequest();
$edit_requests = $editRequestObj->getRequestsByAuthor($_SESSION['user_id']);
?>

<div class="max-w-4xl mx-auto">
  <h2 class="text-2xl font-semibold text-primary text-center mb-10">Notifications & Edit Requests</h2>

  <div class="bg-white p-8 rounded-2xl shadow-md mb-10">
    <h3 class="text-xl font-semibold text-primary mb-6">Your Notifications</h3>
    <div class="space-y-4">
      <?php if (!empty($notifications)): ?>
        <?php foreach ($notifications as $notification): ?>
          <div class="p-4 rounded-lg <?php echo $notification['is_read'] ? 'bg-gray-100' : 'bg-blue-100'; ?>">
            <p class="text-gray-800"><?php echo htmlspecialchars($notification['message']); ?></p>
            <p class="text-xs text-gray-500 mt-2"><?php echo date("F j, Y, g:i a", strtotime($notification['created_at'])); ?></p>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-center text-gray-500">You have no notifications.</p>
      <?php endif; ?>
    </div>
  </div>

  <div class="bg-white p-8 rounded-2xl shadow-md">
    <h3 class="text-xl font-semibold text-primary mb-6">Edit Requests</h3>
    <div class="space-y-4">
      <?php if (!empty($edit_requests)): ?>
        <?php foreach ($edit_requests as $request): ?>
          <div class="p-4 rounded-lg bg-gray-100 flex justify-between items-center">
            <div>
              <p class="text-gray-800"><b><?php echo htmlspecialchars($request['username']); ?></b> wants to edit your article: <b><?php echo htmlspecialchars($request['title']); ?></b></p>
              <p class="text-xs text-gray-500 mt-2"><?php echo date("F j, Y, g:i a", strtotime($request['created_at'])); ?></p>
            </div>
            <div class="flex gap-4">
              <form action="core/handleForms.php" method="POST">
                <input type="hidden" name="request_id" value="<?php echo $request['request_id']; ?>">
                <button type="submit" name="approveEditRequestBtn" class="bg-green-500 text-white px-4 py-2 rounded-lg font-semibold text-sm hover:bg-green-600">Approve</button>
              </form>
              <form action="core/handleForms.php" method="POST">
                <input type="hidden" name="request_id" value="<?php echo $request['request_id']; ?>">
                <button type="submit" name="rejectEditRequestBtn" class="bg-red-500 text-white px-4 py-2 rounded-lg font-semibold text-sm hover:bg-red-600">Reject</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-center text-gray-500">You have no pending edit requests.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

</main>
<footer class="bg-primary text-white text-center py-4 mt-auto">
  <p>&copy; <?php echo date("Y"); ?> School Publication. All Rights Reserved.</p>
</footer>
</body>
</html>
