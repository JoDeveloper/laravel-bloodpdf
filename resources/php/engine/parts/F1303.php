<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1303 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l2 = 0;
do {
do {
do {
$t0 = (($l1 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 2; } else { break 3; }
} while (false);
$t1 = __loadI64((($l0 + 312) & 0xFFFFFFFF));
$s0 = (int)(($t1 !== 0));
return $s0;
} while (false);
do {
$t2 = __loadI64((($l0 + 336) & 0xFFFFFFFF));
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t4 = __loadI64((($l0 + 312) & 0xFFFFFFFF));
$l2 = (int)(($t4 !== 0));
} while (false);
return $l2;
}
}
