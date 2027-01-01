<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2116 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI6416U((((((($l1 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF) + 1261912) & 0xFFFFFFFF));
$l1 = $t0;
$l4 = __shru64($l1, 10);
$l5 = $l2 << ($l4 & 63);
$l1 = $l1 & 1023;
$l1 = (__ltu64($l1, 617)) ? $l1 : 0;
$l6 = ((($l1 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
$t1 = __loadI64((($l6 + 1266560) & 0xFFFFFFFF));
$l7 = $t1;
F20::run(($l3 + 16) & 0xFFFFFFFF, $l5, 0, $l7, 0);
$t2 = __loadI64((($l6 + 1266568) & 0xFFFFFFFF));
F20::run($l3, $l5, 0, $t2, 0);
__storeI64($l0, __sub64(292, $l1));
__storeI64($l0 + 24, __add64((($l2 ^ -1) & 1), (__shru64($l7, (__sub64(7, $l4))))));
$t3 = __loadI64($l3 + 24);
$t4 = __loadI64($l3 + 16);
$l2 = $t4;
$t5 = __loadI64($l3 + 8);
$l1 = __add64($l2, $t5);
$l2 = __add64($t3, (((int)(__ltu64($l1, $l2)))));
__storeI64($l0 + 8, __shru64($l2, 6));
__storeI64($l0 + 16, ($l2 << (58 & 63)) | (__shru64($l1, 6)));
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
