<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F892 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$t0 = __loadI32($l0);
$l2 = $t0;
do {
do {
$t1 = __loadI64($l0 + 16);
$l3 = $t1;
$t2 = __loadI64($l0 + 8);
$l4 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t2;
$t3 = __ltu64($l4, 8);
if ($t3) { break 1; }
do {
$t4 = !__ltu64($l4, 17);
if ($t4) { break 1; }
$l0 = (($l3 < -6917529027641081856)) ? $l0 : $l2;
$t5 = __loadI64((((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$t6 = __loadI64($l0);
F19::run($l1, ($l4 ^ $t5) ^ -6884282663029611473, 0, $t6 ^ -6884282663029611473, 0);
$t7 = __loadI64($l1 + 8);
$t8 = __loadI64($l1);
$l4 = $t7 ^ $t8;
break 3;
} while (false);
$t9 = F922::run($l0);
$l4 = $t9;
break 2;
} while (false);
do {
$t10 = __ltu64(3, $l4);
if ($t10) { break 1; }
do {
$t11 = (((int)(($l4 === 0))) === 0);
if ($t11) { break 1; }
$l4 = 0;
break 3;
} while (false);
$l0 = (($l3 < -6917529027641081856)) ? $l0 : $l2;
$t12 = __loadI648U((($l0 + (((__shru64($l4, 1)) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t13 = __loadI648U($l0);
$t14 = __loadI648U((((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$l4 = ((($t12 << (8 & 63)) | $t13) | ($t14 << (16 & 63))) | ($l4 << (24 & 63));
break 2;
} while (false);
$l0 = (($l3 < -6917529027641081856)) ? $l0 : $l2;
$t15 = __loadI6432U($l0);
$t16 = __loadI6432U((((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$t17 = __add64($l4, $t15);
$l4 = $t16;
$l4 = (__add64($t17, $l4)) ^ ($l4 << (32 & 63));
} while (false);
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l4;
}
}
