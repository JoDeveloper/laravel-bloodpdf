<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F87 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
do {
do {
do {
$t0 = (((int)(($l1 === 0))) === 0);
if ($t0) { break 1; }
F88::run($l0, 48);
break 2;
} while (false);
$l3 = $l1;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = ($l1 > -1);
if ($t1) { break 1; }
$t2 = ($l1 === (PHP_INT_MIN));
if ($t2) { break 2; }
$l3 = __sub64(0, $l1);
} while (false);
do {
do {
$t3 = __ltu64(4294967295, $l3);
if ($t3) { break 1; }
$l4 = (__divu((($l3 & 0xFFFFFFFF)), 1000));
break 2;
} while (false);
$l4 = __divu64($l3, 1000);
} while (false);
$l5 = __sub64($l3, (__mul64($l4, 1000)));
$t4 = __ltu64($l3, $l5);
if ($t4) { break 2; }
$l6 = ($l5 & 0xFFFFFFFF);
do {
do {
$t5 = __ltu64($l3, 1000000);
if ($t5) { break 1; }
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l7 === 28);
if ($t6) { break 3; }
__storeI328((((($l2 + 4) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF), 0);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l3 = 0;
$l5 = 0;
do {
$t7 = ($l6 === 0);
if ($t7) { break 1; }
$l7 = __remu($l6, 10);
$l3 = (($l7) ? ($l7 | 48) : 0);
do {
do {
$l8 = __remu((__divu($l6, 10)), 10);
$t8 = $l7 | $l8;
if ($t8) { break 1; }
$l9 = ((int)(($l7 !== 0)));
break 2;
} while (false);
$l9 = ($l7) ? 2 : 1;
$l3 = ($l3 << (8 & 63)) | (($l8 | 48));
} while (false);
$l5 = ((((((__divu($l6, 100)) + 48) & 0xFFFFFFFF)) << (8 & 63)) | ($l3 << (16 & 63))) | 46;
$l3 = __add64($l9, 2);
} while (false);
$l7 = ($l4 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = __add64($l3, 1);
$t9 = ($l3 === 0);
if ($t9) { break 5; }
$l8 = __divu($l7, 10);
$l5 = ($l5 << (8 & 63)) | (((((__mul32($l8, 4294967286)) + $l7) & 0xFFFFFFFF) | 48));
$l6 = (int)(($l7 > 9));
$l7 = $l8;
$t10 = $l6;
if ($t10) { continue 1; }
break;
}
do {
$t11 = ($l1 > -1);
if ($t11) { break 1; }
$l3 = __add64($l3, 1);
$t12 = ($l3 === 0);
if ($t12) { break 6; }
$l5 = ($l5 << (8 & 63)) | 45;
} while (false);
F91::run($l0, $l5);
$l4 = __sub64(8, $l3);
$t13 = !__ltu64($l4, 9);
if ($t13) { break 6; }
$t14 = __loadI64($l0 + 24);
$l3 = $t14;
$l4 = __sub64($l3, $l4);
$t15 = __ltu64($l3, $l4);
if ($t15) { break 7; }
__storeI64($l0 + 24, (__ltu64($l4, $l3)) ? $l4 : $l3);
break 11;
} while (false);
$t16 = ($l4 === 0);
if ($t16) { break 7; }
$l3 = 12;
break 8;
} while (false);
F38::run(2138061954, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2138061954, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2138061954, 154);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2138061954, 184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2138061954, 196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2138061954, 193);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l2 + 15, 48);
$l3 = 11;
break 2;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = __ltu64($l4, 4294967296);
if ($t17) { break 2; }
$l5 = __add64($l3, -1);
$t18 = __ltu64($l3, $l5);
if ($t18) { break 5; }
$l9 = __divu64($l4, 10);
__storeI328((((($l2 + 4) & 0xFFFFFFFF) + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF), (((__add64((__mul64($l9, 246)), $l4)) & 0xFFFFFFFF)) | 48);
$l3 = $l5;
$l4 = $l9;
continue 1;
}
} while (false);
$l7 = ($l4 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l7 === 0);
if ($t19) { break 2; }
$l4 = __add64($l3, -1);
$t20 = __ltu64($l3, $l4);
if ($t20) { break 5; }
$l8 = __divu($l7, 10);
__storeI328((((($l2 + 4) & 0xFFFFFFFF) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), (((__mul32($l8, 246)) + $l7) & 0xFFFFFFFF) | 48);
$l3 = $l4;
$l7 = $l8;
continue 1;
}
} while (false);
do {
do {
$t21 = ($l1 <= -1);
if ($t21) { break 1; }
$l4 = $l3;
break 2;
} while (false);
$l4 = __add64($l3, -1);
$t22 = __ltu64($l3, $l4);
if ($t22) { break 5; }
__storeI328((((($l2 + 4) & 0xFFFFFFFF) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), 45);
} while (false);
do {
do {
$t23 = $l6;
if ($t23) { break 1; }
$l5 = -12;
break 2;
} while (false);
__storeI328($l2 + 16, 46);
__storeI328($l2 + 17, ((__divu($l6, 100)) + 48) & 0xFFFFFFFF);
do {
$l7 = __divu($l6, 10);
$l8 = __remu($l7, 10);
$l7 = ((__mul32($l7, 4294967286)) + $l6) & 0xFFFFFFFF;
$t24 = $l8 | $l7;
if ($t24) { break 1; }
$l5 = -14;
break 2;
} while (false);
__storeI328($l2 + 18, $l8 | 48);
do {
$t25 = $l7;
if ($t25) { break 1; }
$l5 = -15;
break 2;
} while (false);
__storeI328($l2 + 19, $l7 | 48);
$l5 = -16;
} while (false);
F90::run($l0, ((($l2 + 4) & 0xFFFFFFFF) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF, 16);
$t26 = __loadI64($l0 + 24);
$l3 = $t26;
$l4 = __add64((__sub64($l3, (__add64($l4, $l5)))), -16);
$t27 = __ltu64($l3, $l4);
if ($t27) { break 5; }
__storeI64($l0 + 24, (__ltu64($l4, $l3)) ? $l4 : $l3);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
F38::run(2138061954, 234);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2138061954, 266);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2138061954, 292);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2138061954, 397);
throw new \RuntimeException('wasm trap: unreachable');
}
}
