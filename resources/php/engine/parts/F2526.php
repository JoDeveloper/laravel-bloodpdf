<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2526 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l7 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
$l6 = $l6 & 255;
$t0 = ($l6 !== 1);
if ($t0) { break 1; }
F2096::run(($l7 + 8) & 0xFFFFFFFF, $l4, $l5, 1, ($l0 + 280) & 0xFFFFFFFF);
$t1 = __loadI32($l7 + 8);
$l6 = $t1;
$t2 = __loadI64($l7 + 16);
$l5 = $t2;
F2500::run($l0, $l1, $l2, $l3, (($l5 === 0)) ? 1298624 : $l6, $l5, 1);
$t3 = __loadI64($l7 + 24);
$t4 = ($t3 === 0);
if ($t4) { break 2; }
F85::run($l6);
break 2;
} while (false);
F2500::run($l0, $l1, $l2, $l3, $l4, $l5, (int)(($l6 === 2)));
} while (false);
$__bloodpdfEngineG0 = ($l7 + 32) & 0xFFFFFFFF;
}
}
