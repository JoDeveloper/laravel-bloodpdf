<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F923 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$t0 = __loadI32($l0);
$t1 = __loadI64($l0 + 16);
$l2 = $t1;
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? $l0 : $t0;
$t2 = __loadI64($l0 + 8);
$l5 = ($l3) ? ((__shru64($l2, 56)) & 31) : $t2;
$l2 = $l5;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l2 === 0);
if ($t3) { break 2; }
$l2 = __add64($l2, -1);
$t4 = __loadI328U($l4);
$l3 = $t4;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t5 = ($l3 < 204);
if ($t5) { continue 1; }
break;
}
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = !__ltu64($l2, $l5);
if ($t6) { break 2; }
F238::run($l1, $l0, $l2);
$t7 = __loadI64($l1 + 8);
$l2 = $t7;
$l3 = 1;
$t8 = __loadI32($l1);
$l4 = $t8;
$t9 = F1609::run($l4);
$t10 = $t9 & 1;
if ($t10) { break 3; }
$t11 = F184::run($l4);
$l6 = $t11;
$t12 = (($l4 & 4294967168) === 2304);
if ($t12) { break 3; }
$t13 = $l6 & 1;
if ($t13) { break 3; }
$t14 = ((($l4 + 4294959062) & 0xFFFFFFFF) < 5);
if ($t14) { break 3; }
$t15 = ((($l4 + 4294959002) & 0xFFFFFFFF) < 4);
if ($t15) { break 3; }
$t16 = ($l4 !== 3635);
if ($t16) { continue 1; }
break 3;
}
} while (false);
$l3 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l3;
}
}
