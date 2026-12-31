<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F661 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l6 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
do {
$t0 = (($l5 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t0 === 0) { break 2; } elseif ($t0 === 1) { break 1; } else { break 3; }
} while (false);
F1054::run($l6, $l1, $l2, $l3, $l4, 1);
break 3;
} while (false);
F838::run(($l6 + 24) & 0xFFFFFFFF, $l3, $l4, 1, $l0);
$t1 = __loadI32($l6 + 24);
$l5 = $t1;
$t2 = __loadI64($l6 + 32);
$l4 = $t2;
F1054::run($l6, $l1, $l2, (($l4 === 0)) ? 437376 : $l5, $l4, 1);
$t3 = __loadI64($l6 + 40);
$t4 = ($t3 === 0);
if ($t4) { break 2; }
F70::run($l5);
break 2;
} while (false);
F1054::run($l6, $l1, $l2, $l3, $l4, 0);
} while (false);
$t5 = F95::run($l0, $l6);
$l0 = $t5;
$__bloodpdfEngineG0 = ($l6 + 48) & 0xFFFFFFFF;
return $l0;
}
}
