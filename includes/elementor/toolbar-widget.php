<?php
if (!defined('ABSPATH')) exit;

class PW_Toolbar_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'pw_toolbar';
    }

    public function get_title() {
        return 'PW Toolbar';
    }

    public function get_icon() {
        return 'eicon-search';
    }

    public function get_categories() {
        return ['general'];
    }

    protected function render() {

        $search = isset($_GET['s']) ? esc_attr($_GET['s']) : '';
        $orderby = isset($_GET['orderby']) ? esc_attr($_GET['orderby']) : 'date';
        $order = isset($_GET['order']) ? esc_attr($_GET['order']) : 'DESC';

        ?>
        <form method="GET" action="<?php echo esc_url( get_permalink() ); ?>" class="pw-toolbar">

            <!-- SEARCH -->
            <div class="pw-search-wrap">
                <input type="text" name="s" value="<?php echo $search; ?>" placeholder="Search..." class="pw-search-input">
            </div>

            <!-- SORT ICON DROPDOWN -->
            <div class="pw-sort-wrap">
                <button type="button" class="pw-sort-toggle">
                    <span class="pw-sort-label">Sort</span>
                    <span class="pw-icon">⏷</span>
                </button>

                <div class="pw-sort-dropdown">
                    <button type="submit" name="orderby" value="date">Newest</button>
                    <button type="submit" name="orderby" value="title">Title</button>
                    <button type="submit" name="orderby" value="menu_order">Manual</button>
                </div>
            </div>

            <!-- ORDER TOGGLE -->
            <div class="pw-order-wrap">
                <input type="hidden" name="order" value="<?php echo $order; ?>">
                <button type="button" class="pw-order-toggle">
                    <?php echo $order === 'ASC' ? '↑' : '↓'; ?>
                </button>
            </div>

        </form>

        <script>
        document.addEventListener("DOMContentLoaded", function(){

            const sortToggle = document.querySelector(".pw-sort-toggle");
            const dropdown = document.querySelector(".pw-sort-dropdown");
            const orderToggle = document.querySelector(".pw-order-toggle");
            const orderInput = document.querySelector("input[name='order']");

            if(sortToggle){
                sortToggle.addEventListener("click", function(){
                    dropdown.classList.toggle("active");
                });
            }

            if(orderToggle){
                orderToggle.addEventListener("click", function(){
                    if(orderInput.value === "ASC"){
                        orderInput.value = "DESC";
                        orderToggle.textContent = "↓";
                    } else {
                        orderInput.value = "ASC";
                        orderToggle.textContent = "↑";
                    }
                });
            }

        });
        </script>

        <?php
    }
}
