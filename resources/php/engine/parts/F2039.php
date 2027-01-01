<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2039 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
$t0 = ($l1 < 14);
if ($t0) { break 1; }
$t1 = __loadI64((($l0 + 56) & 0xFFFFFFFF));
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$l3 = __add64($l1, -14);
$t3 = __loadI64($l0 + 32);
$t4 = !__ltu64($l3, $t3);
if ($t4) { break 1; }
$l2 = 1;
$t5 = __loadI32($l0 + 24);
$l1 = ($t5 + (__mul32((($l3 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF;
$t6 = __loadI328U($l1 + 1608);
$t7 = $t6;
if ($t7) { break 1; }
$t8 = __loadI328U($l1 + 1609);
$l2 = $t8;
} while (false);
return $l2;
}
}
