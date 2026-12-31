<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F739 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
do {
$l6 = __add64($l2, 4);
$t0 = __ltu64($l6, $l2);
if ($t0) { break 1; }
$l7 = 0;
$t1 = __ltu64($l3, $l6);
if ($t1) { break 4; }
$t2 = __ltu64($l1, $l6);
if ($t2) { break 4; }
$t3 = F724::run($l0, $l1, $l2);
$l8 = $t3;
$t4 = F724::run($l0, $l1, __add64($l2, 2));
$l9 = $t4;
$l10 = $l9 & 65535;
do {
do {
do {
do {
do {
$t5 = (($l8 & 65535) + 4294967295) & 0xFFFFFFFF;
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } else { break 9; }
} while (false);
$l2 = __add64(($l10 << (1 & 63)), $l6);
$t6 = __ltu64($l3, $l2);
if ($t6) { break 8; }
$t7 = __ltu64($l1, $l2);
if ($t7) { break 8; }
$t8 = (($l9 & 65535) === 1);
if ($t8) { break 4; }
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = !__ltu64($l2, $l10);
if ($t9) { break 8; }
$l3 = __add64((__shru64((__sub64($l10, $l2)), 1)), $l2);
$t10 = ($l3 <= -1);
if ($t10) { break 4; }
$l7 = __add64($l6, ($l3 << (1 & 63)));
$t11 = __ltu64($l7, $l6);
if ($t11) { break 3; }
do {
$l8 = $l4 & 65535;
$t12 = F724::run($l0, $l1, $l7);
$l9 = $t12 & 65535;
$t13 = ($l8 >= $l9);
if ($t13) { break 1; }
$l10 = $l3;
continue 2;
} while (false);
do {
$t14 = ($l8 <= $l9);
if ($t14) { break 1; }
$l2 = __add64($l3, 1);
continue 2;
} while (false);
break;
}
$l7 = ($l3 << (32 & 63)) | 1;
break 8;
} while (false);
$l2 = __add64((__mul64($l10, 6)), $l6);
$t15 = __ltu64($l3, $l2);
if ($t15) { break 7; }
$t16 = __ltu64($l1, $l2);
if ($t16) { break 7; }
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = !__ltu64($l3, $l10);
if ($t17) { break 7; }
$l11 = __add64((__shru64((__sub64($l10, $l3)), 1)), $l3);
F19::run($l5, $l11, 0, 6, 0);
do {
do {
do {
do {
$t18 = __loadI64($l5 + 8);
$t19 = (((int)(($t18 === 0))) === 0);
if ($t19) { break 1; }
$t20 = __loadI64($l5);
$l2 = __add64($l6, $t20);
$t21 = __ltu64($l2, $l6);
if ($t21) { break 2; }
$t22 = F724::run($l0, $l1, $l2);
$l8 = $t22;
$l7 = __add64($l2, 2);
$t23 = __ltu64($l7, $l2);
if ($t23) { break 3; }
$t24 = F724::run($l0, $l1, $l7);
$l9 = $t24;
do {
$l12 = $l4 & 65535;
$t25 = ($l12 >= ($l8 & 65535));
if ($t25) { break 1; }
$l10 = $l11;
continue 6;
} while (false);
$t26 = ($l12 > ($l9 & 65535));
if ($t26) { break 4; }
$l6 = __add64($l2, 4);
$t27 = !__ltu64($l6, $l2);
if ($t27) { break 10; }
F38::run(611425496, 204);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(611425496, 170);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(611425496, 166);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(611425496, 180);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = __add64($l11, 1);
continue 1;
}
} while (false);
F38::run(611425496, 92);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(611425496, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t28 = F724::run($l0, $l1, $l6);
$l7 = ((int)((($t28 & 65535) === ($l4 & 65535))));
break 4;
} while (false);
F38::run(611425496, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t29 = F724::run($l0, $l1, $l6);
$l7 = ((__add64(($t29 & 65535), (((($l4 - $l8) & 0xFFFFFFFF)) & 65535))) << (32 & 63)) | 1;
break 2;
} while (false);
$l7 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
return $l7;
}
}
