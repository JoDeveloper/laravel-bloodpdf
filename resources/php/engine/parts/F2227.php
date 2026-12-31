<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2227 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l3 = 15;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = __ltu64(4294967295, ($l2 | $l1));
if ($t1) { break 1; }
$t2 = F2004::run(__add64((__mul64($l2, $l1)), 8));
$l3 = $t2;
$t3 = __ltu64(14, $l3);
if ($t3) { break 1; }
do {
do {
$t4 = __ltu64(1, $l3);
if ($t4) { break 1; }
$l1 = 32 << ($l3 & 63);
break 2;
} while (false);
$t5 = __loadI6416U((((((($l3 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF) + 389918) & 0xFFFFFFFF));
$l1 = $t5;
} while (false);
$l1 = __add64($l1, -8);
do {
$t6 = (($l2 & (__add64($l2, -1))) !== 0);
if ($t6) { break 1; }
$l1 = __shru64($l1, (__ctz64($l2)));
break 2;
} while (false);
$l1 = __divu64($l1, $l2);
} while (false);
__storeI64($l0 + 8, $l1);
__storeI64($l0, $l3);
}
}
