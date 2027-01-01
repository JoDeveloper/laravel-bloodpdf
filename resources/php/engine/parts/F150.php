<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F150 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = (namespace\__loadF64($l2));
$l1 = $l1 & 1;
if ((($l1 === 0))) { goto B3; }
$t2 = namespace\__loadF64($l0 + 104);
$l4 = $l4 + $t2;
$t3 = namespace\__loadF64($l0 + 96);
namespace\__storeF64($l2, $l4 + $t3);
B3:
$l2 = (namespace\f74($l3, 280, 1540755927));
namespace\__copy($__bloodpdfEngineM, $l2, $l0, 240);
namespace\__zero24($l2 + 240);
namespace\__storeI328($l2 + 272, $l1);
namespace\__storeF64($l2 + 264, $l4);
}
}
