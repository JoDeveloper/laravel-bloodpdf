<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2357 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
do {
$t0 = ($l5 === 0);
if ($t0) { break 1; }
do {
$t1 = !__ltu64($l5, $l4);
if ($t1) { break 1; }
do {
$l5 = __sub64($l4, $l5);
$t2 = __ltu64(7, $l5);
if ($t2) { break 1; }
$l3 = ($l3 << (8 & 63)) | (__shru64($l2, 56));
$l2 = ($l2 << (8 & 63)) | (__shru64($l1, 56));
$l5 = $l5 << (3 & 63);
$l6 = -1 << ($l5 & 63);
$l1 = (($l1 & ($l6 ^ -1)) | (46 << ($l5 & 63))) | (($l6 & $l1) << (8 & 63));
$l4 = __add64($l4, 1);
break 3;
} while (false);
$l6 = $l5 << (3 & 63);
do {
$t3 = __ltu64(15, $l5);
if ($t3) { break 1; }
$l3 = ($l3 << (8 & 63)) | (__shru64($l2, 56));
$l5 = __add64($l6, -64);
$l6 = -1 << ($l5 & 63);
$l2 = (($l2 & ($l6 ^ -1)) | (46 << ($l5 & 63))) | (($l6 & $l2) << (8 & 63));
$l4 = __add64($l4, 1);
break 3;
} while (false);
$l5 = $l6 & 56;
$l6 = -1 << ($l5 & 63);
$l3 = (($l3 & ($l6 ^ -1)) | (46 << ($l5 & 63))) | (($l6 & $l3) << (8 & 63));
$l4 = __add64($l4, 1);
break 2;
} while (false);
$l4 = (__sub64($l5, $l4)) << (3 & 63);
$l7 = __sub64(48, $l4);
$l6 = __add64($l4, 16);
$l3 = (__shru64($l2, $l7)) | ($l3 << ($l6 & 63));
$l2 = (__shru64($l1, $l7)) | ($l2 << ($l6 & 63));
$l1 = ((__add64((65536 << ($l4 & 63)), 4611686018427387888)) & 3472328296227679792) | ($l1 << ($l6 & 63));
$l4 = __add64($l5, 2);
} while (false);
__storeI64($l0 + 24, $l4);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l2);
__storeI64($l0, $l1);
}
}
