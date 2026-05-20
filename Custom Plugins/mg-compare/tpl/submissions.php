<style>
  #mg-submission {text-align: left; border-collapse:collapse;}
  #mg-submission th, #mg-submission td {padding: 5px;}
  #mg-submission tr:nth-child(odd) { background-color: #ddd; }
</style>


<table id="mg-submission">
  <tr>
    <th>View</th>
    <th>City & Zip</th>
    <th>Situation</th>
    <th>Banks</th>
    <th>Lang</th>
    <th>First name</th>
    <th>Last name</th>
    <th>Phone</th>
    <th>Email</th>
    <th>Address</th>
    <th>Availability</th>
    <th>Comments</th>
    <th>Submitted</th>
    <th>IP</th>
  </tr>
  <?php foreach ($submissions as $s): $json = json_decode($s->json); ?>
  <tr>
    <td><a href="/wp-admin/admin.php?page=mg-compare-submissions&id=<?php echo $s->id ?>">View</a></td>
    <td><?php echo $s->zipcode . ', ' . $s->city; ?></td>
    <td><?php echo $json->step2->situation; ?></td>
    <td><?php echo $s->banks; ?></td>
    <td><?php echo $s->lang; ?></td>
    <td><?php echo $s->fname; ?></td>
    <td><?php echo $s->lname; ?></td>
    <td><?php echo $s->phone; ?></td>
    <td><?php echo $s->email; ?></td>
    <td><?php echo $s->street . ' ' . $s->house_number . ', ' . $s->city; ?></td>
    <td><?php echo $s->availability; ?></td>
    <td><?php echo $s->comments; ?></td>
    <td><?php echo $s->date_submitted; ?></td>
    <td><?php echo $s->ip; ?></td>
  </tr>
  <?php endforeach; ?>