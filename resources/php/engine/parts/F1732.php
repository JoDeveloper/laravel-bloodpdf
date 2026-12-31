<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1732 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l10 = 0;
do {
$l11 = (int)(($l1 === 0));
$t0 = $l11;
if ($t0) { break 1; }
$t1 = F720::run($l1, 1, 3253753787);
$l10 = ($t1 & 0xFFFFFFFF);
$l12 = ($l1 & 0xFFFFFFFF);
$t2 = ($l12 === 0);
if ($t2) { break 1; }
__fill($__bloodpdfEngineM, $l10, 1, $l12);
} while (false);
$l13 = 0;
$l14 = 0;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = ($l13 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l1 === $l13);
if ($t3) { break 2; }
$t4 = ($l7 === $l13);
if ($t4) { break 4; }
do {
do {
$t5 = __loadI328U((($l6 + $l12) & 0xFFFFFFFF));
$t6 = $t5;
if ($t6) { break 1; }
$t7 = !__ltu64($l13, $l3);
if ($t7) { break 7; }
$t8 = __loadI328U((($l2 + $l12) & 0xFFFFFFFF));
$t9 = $t8;
if ($t9) { break 2; }
} while (false);
$l13 = __add64($l13, 1);
$l12 = ($l12 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l13 = __add64($l13, 1);
__storeI328((($l10 + $l12) & 0xFFFFFFFF), 0);
$l14 = 1;
continue 2;
} while (false);
break;
}
$t10 = (($l14 & 1) === 0);
if ($t10) { break 6; }
$l15 = $l8 - $l9;
$l16 = 0;
$l8 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l16 === 64);
if ($t11) { break 6; }
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l8 = 0.0;
$l17 = 0;
$l9 = $l15;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l17 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = $l14;
$l13 = $l17;
$t12 = ($l1 === $l13);
if ($t12) { break 3; }
$t13 = ($l7 === $l13);
if ($t13) { break 7; }
$l14 = ($l12 + 1) & 0xFFFFFFFF;
$l17 = __add64($l13, 1);
$t14 = __loadI328U((($l6 + $l12) & 0xFFFFFFFF));
$t15 = $t14;
if ($t15) { continue 1; }
break;
}
do {
$t16 = __loadI328U((($l10 + $l12) & 0xFFFFFFFF));
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$t18 = __loadF64((($l0 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $l9 - $t18;
continue 2;
} while (false);
do {
$t19 = !__ltu64($l13, $l5);
if ($t19) { break 1; }
$t20 = __loadF64((($l4 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l18 = $t20;
$l8 = $l8 + ((($l18 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l18))[1]) & 9223372036854775807))) ? (0.0) : $l18) : (0.0));
continue 2;
} while (false);
break;
}
F41::run(1626876893, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t21 = ($l9 <= (0.0));
if ($t21) { break 1; }
$t22 = (((int)(($l8 <= (0.0)))) === 0);
if ($t22) { break 2; }
} while (false);
$l8 = 0.0;
break 7;
} while (false);
$l18 = 1.0;
do {
$t23 = ($l8 < (1.0));
if ($t23) { break 1; }
$l13 = \unpack('q', \pack('e', $l8))[1];
$t24 = __ltu64(9218868437227405312, ($l13 & 9223372036854775807));
if ($t24) { break 1; }
$l18 = (($l8 > (1.0))) ? $l8 : (\unpack('e', \pack('q', ($l13 & 4607182418800017408)))[1]);
} while (false);
$l8 = __fdiv($l9, $l18);
$l13 = 0;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l13 & 0xFFFFFFFF);
$l12 = ($l10 + $l14) & 0xFFFFFFFF;
$l20 = ($l14 << (3 & 31)) & 0xFFFFFFFF;
$l14 = ($l4 + $l20) & 0xFFFFFFFF;
$l20 = ($l0 + $l20) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l1 === $l13);
if ($t25) { break 2; }
do {
do {
$t26 = __loadI328U($l12);
$t27 = $t26;
if ($t27) { break 1; }
$t28 = !__ltu64($l13, $l5);
if ($t28) { break 10; }
$t29 = __loadF64($l14);
$l9 = $t29;
$t30 = __loadF64($l20);
$t31 = (($l8 * ((($l9 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l9))[1]) & 9223372036854775807))) ? (0.0) : $l9) : (0.0))) < ($t30 + (-0.0001)));
if ($t31) { break 2; }
} while (false);
$l13 = __add64($l13, 1);
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$l20 = ($l20 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l13 = __add64($l13, 1);
$l19 = 1;
__storeI328($l12, 1);
continue 2;
} while (false);
break;
}
$t32 = $l19 & 1;
if ($t32) { continue 1; }
break 6;
}
} while (false);
F41::run(1626876893, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1626876893, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1626876893, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1626876893, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t33 = $l11;
if ($t33) { break 1; }
F70::run($l10);
} while (false);
$l13 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t34 = ($l1 === $l13);
if ($t34) { break 5; }
do {
$t35 = ($l7 === $l13);
if ($t35) { break 1; }
do {
$t36 = __loadI328U($l6);
$t37 = $t36;
if ($t37) { break 1; }
$t38 = !__ltu64($l13, $l3);
if ($t38) { break 4; }
$t39 = __loadI328U($l2);
$t40 = ($t39 !== 1);
if ($t40) { break 1; }
$t41 = !__ltu64($l13, $l5);
if ($t41) { break 5; }
$t42 = __loadF64($l4);
$l9 = $t42;
$l9 = $l8 * ((($l9 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l9))[1]) & 9223372036854775807))) ? (0.0) : $l9) : (0.0));
$t43 = __loadF64($l0);
$t44 = (((int)(($l9 > $t43))) === 0);
if ($t44) { break 1; }
__storeF64($l0, $l9);
} while (false);
$l13 = __add64($l13, 1);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F41::run(1626876893, 153);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1626876893, 156);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1626876893, 163);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t45 = $l11;
if ($t45) { break 1; }
F70::run($l10);
} while (false);
}
}
