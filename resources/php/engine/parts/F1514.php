<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1514 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l1 = 1;
do {
$t0 = __loadI328U((($l0 + 1488) & 0xFFFFFFFF));
$l2 = $t0;
$t1 = ($l2 === 2);
if ($t1) { break 1; }
do {
$t2 = ($l2 !== 3);
if ($t2) { break 1; }
$t3 = __loadF64((($l0 + 1480) & 0xFFFFFFFF));
$t4 = ($t3 != (0.0));
if ($t4) { break 2; }
} while (false);
$t5 = __loadI328U((($l0 + 1560) & 0xFFFFFFFF));
$l2 = $t5;
$t6 = ($l2 === 2);
if ($t6) { break 1; }
do {
$t7 = ($l2 !== 3);
if ($t7) { break 1; }
$t8 = __loadF64((($l0 + 1552) & 0xFFFFFFFF));
$t9 = ($t8 != (0.0));
if ($t9) { break 2; }
} while (false);
$t10 = __loadI328U((($l0 + 1584) & 0xFFFFFFFF));
$l2 = $t10;
$t11 = ($l2 === 2);
if ($t11) { break 1; }
$t12 = __loadF64((($l0 + 1576) & 0xFFFFFFFF));
$l1 = ((int)(($l2 === 3))) & ((int)(($t12 != (0.0))));
} while (false);
return $l1;
}
}
