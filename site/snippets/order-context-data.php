<?php

/**
 * Order Context Data Helper
 * Prepares order context data for JavaScript consumption
 */

$orderContexts = $site->orderContexts()->toStructure();
$contextData = [];

if ($orderContexts && $orderContexts->isNotEmpty()) {
    foreach ($orderContexts as $contextItem) {
        $areas = $contextItem->area();
        $areasArray = [];
        
        // Convert areas to simple array
        if ($areas) {
            if (method_exists($areas, 'toArray')) {
                $areasArray = $areas->toArray();
            } elseif (is_array($areas)) {
                $areasArray = $areas;
            } else {
                // Try to iterate - this should work for Kirby entries field
                try {
                    $areasArray = [];
                    foreach ($areas as $area) {
                        $areasArray[] = (string) $area;
                    }
                } catch (Exception $e) {
                    // If all fails, treat as string
                    $areasArray = [(string) $areas];
                }
            }
        }
        
        $contextData[] = [
            'context' => $contextItem->context()->value(),
            'areas' => $areasArray,
            'allowOther' => $contextItem->allowother()->toBool()
        ];
    }
}

?>

<!-- Order Context Data for JavaScript -->
<script>
window.orderContextsData = <?= json_encode($contextData) ?>;
<?php if (isset($data['organizationalType']) && isset($data['organizationalUnit'])): ?>
window.orderContextsInitialData = {
    context: <?= json_encode($data['organizationalType']) ?>,
    area: <?= json_encode($data['organizationalUnit']) ?>
};
<?php endif ?>
</script>

<!-- Load Order Context JavaScript -->
<script src="<?= url('assets/js/order-context.js') ?>"></script>