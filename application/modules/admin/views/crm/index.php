<?php include_once(module_path('admin') . 'partials/header-admin.php'); ?>
<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">			
    <?php get_breadcrumb($breadcrumb) ?>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading"><?php echo $title; ?> : Listing</div>
                <div class="panel-body">
                    <?php show_message(); ?>					
                    <?php get_search_form('', $moduleUrl, 'Company Name',0); ?>				
                    <!--GRID START-->
                    <div class="table-container">
                        <table class="table table-bordered table-responsive">
                            <thead>
                                <tr>								
                                    <th width="5%">SN</th>
                                    <th width="15%">Company Name</th>
                                    <th width="*">Contact Person</th>
                                    <th width="10%">Contact No</th>
                                    <th width="10%">Source</th>
                                    <th width="10%">Date</th>
                                    <th width="10%">Lead</th>
                                    <th width="10%">Follow Up</th>
                                    <th width="5%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $columns = 9;
                                if (isset($aGrid->rows) && is_array($aGrid->rows) && !empty($aGrid->rows)) {
                                    $i = get_grid_sn();
                                    foreach ($aGrid->rows as $row) {
                                        $lead = get_count('visit_lead', array('company_id' => $row->company_id));
                                        $follow_up = get_count('visit_follow_up', array('company_id' => $row->company_id));
                                        //debug('qry', 0);
                                        ?>
                                        <tr>
                                            <td><?php echo $i++ ?></td>  
                                            <td><?php echo $row->company_name ?></td>
                                            <td><?php echo $row->contact_person ?></td>
                                            <td><?php echo $row->contact_no ?></td>
                                            <td><?php echo $row->staff_name ?></td>
                                            <td><?php echo config_date($row->date) ?></td>	
                                            <td><?php echo $lead; ?></td>
                                            <td><?php echo $follow_up; ?></td>
                                            <td class="text-center">
                                                <a class="btn btn-sm btn-primary" href="<?php echo $moduleUrl; ?>view/<?php echo $row->company_id ?>">View</a>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    ?>
                                    <tr><td colspan="<?php echo $columns ?>" class="text-center"><?php echo lang('No Records Found'); ?></td></tr>	
                                        <?php
                                    }
                                    ?>
                            </tbody>										
                        </table>
                        <?php
                        if (isset($aGrid->pages)) {
                            echo $aGrid->pages;
                        }
                        ?>
                    </div>
                    <!--GRID STOP-->
                </div>
            </div>
        </div>
    </div><!--/.row-->
</div><!--/.main-->

<?php include_once(module_path('admin') . 'partials/footer-js.php'); ?>
<?php include_once(module_path('admin') . 'partials/footer-admin.php'); ?>
