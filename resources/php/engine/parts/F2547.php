<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2547 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 3152) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = namespace\__loadI32($l1 + 728);
$t1 = namespace\__loadI64($l1 + 736);
F554::run($l4, $t0, $t1, $l2);
namespace\__storeI32($l4 + 3048, 0);
namespace\__fill($__bloodpdfEngineM, ($l4 + 2720) & 0xFFFFFFFF, 0, 63);
if (((($l3 & 1) === 0))) { goto B10; }
namespace\__storeI328($l4 + 3062, 1);
B10:
$l5 = (namespace\__loadF64($l4 + 2848));
$l1 = (F134::run(($l1 + 472) & 0xFFFFFFFF, $l4));
namespace\__storeF64($l0 + 8, $l5);
namespace\__storeI32($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 3152) & 0xFFFFFFFF;
}
}
