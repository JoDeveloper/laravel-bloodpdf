<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F136 {
public static function run($l0) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = 0;
$t0 = __loadI32($l0 + 8);
$t1 = __loadI32($l0);
$l2 = $t1;
$l3 = ($l2) ? $t0 : 0;
$l4 = (int)(($l2 !== 0));
$t2 = __loadI32($l0 + 4);
$l0 = $t2;
do {
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
$t3 = $l3;
if ($t3) { break 1; }
$t4 = (($l4 & 1) === 0);
if ($t4) { break 4; }
do {
$t5 = ($l1 === 0);
if ($t5) { break 1; }
$l5 = $l2;
$l2 = $l1;
break 4;
} while (false);
$l5 = 0;
$t6 = ($l0 === 0);
if ($t6) { break 3; }
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t7 = __loadI32($l2 + 96);
$l2 = $t7;
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$t8 = $l0;
if ($t8) { continue 1; }
break 4;
}
} while (false);
do {
do {
do {
do {
$t9 = (($l4 & 1) === 0);
if ($t9) { break 1; }
do {
$t10 = ($l1 === 0);
if ($t10) { break 1; }
$l5 = $l0;
$l0 = $l2;
$l2 = $l1;
break 5;
} while (false);
$l5 = 0;
$t11 = $l0;
if ($t11) { break 2; }
break 3;
} while (false);
F70::run(1191444);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t12 = __loadI32($l2 + 96);
$l2 = $t12;
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$t13 = $l0;
if ($t13) { continue 1; }
break;
}
} while (false);
$l0 = 0;
} while (false);
do {
do {
$t14 = __loadI3216U($l2 + 94);
$t15 = ($l5 >= $t14);
if ($t15) { break 1; }
$l1 = $l2;
break 2;
} while (false);
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t16 = __loadI32($l2);
$l1 = $t16;
$t17 = ($l1 === 0);
if ($t17) { break 2; }
$t18 = __loadI3216U($l2 + 92);
$l5 = $t18;
F24::run($l2, ($l0) ? 144 : 96, 4);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l2 = $l1;
$t19 = __loadI3216U($l1 + 94);
$t20 = ($l5 < $t19);
if ($t20) { break 3; }
continue 1;
}
} while (false);
F24::run($l2, ($l0) ? 144 : 96, 4);
F70::run(1054024);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
do {
$t21 = $l0;
if ($t21) { break 1; }
$l4 = 1;
$l0 = ($l5 + 1) & 0xFFFFFFFF;
$l2 = 0;
continue 2;
} while (false);
$l2 = ((($l1 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 100) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t22 = __loadI32($l2);
$l1 = $t22;
$l2 = ($l1 + 96) & 0xFFFFFFFF;
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$t23 = $l0;
if ($t23) { continue 1; }
break;
}
$l4 = 1;
$l0 = 0;
$l2 = 0;
continue 1;
}
} while (false);
do {
$t24 = __loadI32($l2);
$l0 = $t24;
$t25 = ($l0 === 0);
if ($t25) { break 1; }
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
F24::run($l2, ($l5) ? 144 : 96, 4);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l2 = $l0;
$t26 = __loadI32($l2);
$l0 = $t26;
$t27 = $l0;
if ($t27) { continue 1; }
break;
}
} while (false);
F24::run($l2, ($l5) ? 144 : 96, 4);
} while (false);
}
}
