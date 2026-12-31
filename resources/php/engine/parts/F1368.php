<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1368 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
$t0 = __loadI64($l0 + 16);
$l1 = $t0;
$t1 = __loadI64($l0 + 8);
$l2 = (int)(($l1 < -6917529027641081856));
$t2 = __ltu64((($l2) ? ((__shru64($l1, 56)) & 31) : $t1), 3);
if ($t2) { break 1; }
$t3 = __loadI32($l0);
$l2 = ($l2) ? $l0 : $t3;
$t4 = __loadI328U($l2);
$t5 = ($t4 !== 226);
if ($t5) { break 1; }
$l3 = 1;
$t6 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$t7 = ($t6 !== 128);
if ($t7) { break 1; }
do {
do {
$t8 = __loadI328U((($l2 + 2) & 0xFFFFFFFF));
$t9 = ($t8 + 4294967123) & 0xFFFFFFFF;
if ($t9 === 0) { break 1; } elseif ($t9 === 1) { break 2; } else { break 3; }
} while (false);
$l3 = 0;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
$t10 = F1369::run($l0);
return $t10;
}
}
