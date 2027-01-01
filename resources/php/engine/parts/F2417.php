<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2417 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l3 = 12;
do {
do {
do {
$t0 = $l2;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 3; } else { break 2; }
} while (false);
$t1 = __loadF64($l1);
__storeF64($l0, $t1);
$l3 = 13;
break 2;
} while (false);
$t2 = __loadI32($l1 + 8);
__storeI32($l0 + 8, $t2);
$l3 = 14;
} while (false);
$t3 = __loadI328U((($l1 + $l3) & 0xFFFFFFFF));
__storeI328((($l0 + $l3) & 0xFFFFFFFF), $t3);
}
}
