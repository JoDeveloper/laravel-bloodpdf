<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1224 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 5920) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
do {
$t0 = __loadI64($l0 + 1344);
$t1 = !__ltu64($l1, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 1336);
$t3 = __loadI32((($t2 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t3;
} while (false);
__storeI64($l3 + 40, 0);
__storeI64($l3 + 32, 8);
__storeI32($l3 + 28, 0);
__storeI32($l3 + 24, 264914);
do {
do {
do {
do {
do {
do {
$l5 = ($l0 + 1360) & 0xFFFFFFFF;
$t4 = F545::run($l5, $l1, ($l3 + 24) & 0xFFFFFFFF);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
$t6 = __loadI64($l0 + 264);
$t7 = !__ltu64($l4, $t6);
if ($t7) { break 2; }
$t8 = __loadI32($l0 + 256);
$l1 = ($t8 + (__mul32($l4, 2936))) & 0xFFFFFFFF;
$t9 = __loadF64($l1 + 2520);
$t10 = __loadI328U((($l1 + 2532) & 0xFFFFFFFF));
$t11 = F944::run($t9, $t10);
$t12 = ($t11 != (0.0));
if ($t12) { break 6; }
$t13 = __loadF64($l1 + 2536);
$t14 = __loadI328U((($l1 + 2548) & 0xFFFFFFFF));
$t15 = F944::run($t13, $t14);
$t16 = ($t15 != (0.0));
if ($t16) { break 6; }
$t17 = __loadF64($l1 + 2552);
$t18 = __loadI328U((($l1 + 2564) & 0xFFFFFFFF));
$t19 = F944::run($t17, $t18);
$t20 = ($t19 != (0.0));
if ($t20) { break 6; }
$t21 = __loadF64($l1 + 2568);
$t22 = __loadI328U((($l1 + 2580) & 0xFFFFFFFF));
$t23 = F944::run($t21, $t22);
$t24 = ($t23 != (0.0));
if ($t24) { break 6; }
F365::run(($l3 + 2984) & 0xFFFFFFFF, $l0, $l4);
__storeI328($l3 + 5566, 0);
__storeI3216($l3 + 5564, 2);
__storeI32($l3 + 5560, 4290290580);
__storeI64($l3 + 5552, 4604930618986332160);
__storeI328($l3 + 5550, 0);
__storeI3216($l3 + 5548, 2);
__storeI32($l3 + 5544, 4290290580);
__storeI64($l3 + 5536, 4604930618986332160);
__storeI328($l3 + 5534, 0);
__storeI3216($l3 + 5532, 2);
__storeI32($l3 + 5528, 4290290580);
__storeI64($l3 + 5520, 4604930618986332160);
__storeI328($l3 + 5518, 0);
__storeI3216($l3 + 5516, 2);
__storeI32($l3 + 5512, 4290290580);
__storeI64($l3 + 5504, 4604930618986332160);
$l4 = ($l3 + 2984) & 0xFFFFFFFF;
$t25 = F934::run(($l3 + 4544) & 0xFFFFFFFF, $l2);
$t26 = ($t25 != (0.0));
if ($t26) { break 5; }
$t27 = F934::run(($l3 + 4616) & 0xFFFFFFFF, $l2);
$t28 = ($t27 != (0.0));
if ($t28) { break 5; }
__storeI64($l3 + 4616, 4621819117588971520);
__storeI328($l3 + 4608, 1);
__storeI64($l3 + 4600, 0);
__storeI64($l3 + 4592, 4620693217682128896);
__storeI328($l3 + 4584, 1);
__storeI64($l3 + 4576, 0);
__storeI64($l3 + 4568, 4621819117588971520);
__storeI328($l3 + 4560, 1);
__storeI64($l3 + 4552, 0);
__storeI64($l3 + 4544, 4620693217682128896);
$l4 = ($l3 + 2984) & 0xFFFFFFFF;
break 4;
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 6);
__storeI32($l3 + 4, 0);
__storeI32($l3, 267139);
$t29 = F545::run($l5, $l1, $l3);
$t30 = (($t29 & 1) === 0);
if ($t30) { break 5; }
$t31 = __loadI64($l0 + 264);
$t32 = !__ltu64($l4, $t31);
if ($t32) { break 2; }
$t33 = __loadI32($l0 + 256);
$l1 = ($t33 + (__mul32($l4, 2936))) & 0xFFFFFFFF;
$t34 = __loadI328U((($l1 + 2843) & 0xFFFFFFFF));
$t35 = $t34;
if ($t35) { break 5; }
$t36 = __loadI328U($l1 + 424);
$t37 = $t36;
if ($t37) { break 5; }
$t38 = __loadF64($l1 + 2520);
$t39 = __loadI328U((($l1 + 2532) & 0xFFFFFFFF));
$t40 = F944::run($t38, $t39);
$t41 = ($t40 != (0.0));
if ($t41) { break 5; }
F365::run(($l3 + 48) & 0xFFFFFFFF, $l0, $l4);
__storeI328($l3 + 2630, 0);
__storeI3216($l3 + 2628, 2);
__storeI32($l3 + 2624, 4287329380);
__storeI64($l3 + 2616, 4604930618986332160);
__storeI328($l3 + 2614, 0);
__storeI3216($l3 + 2612, 2);
__storeI32($l3 + 2608, 4287329380);
__storeI64($l3 + 2600, 4604930618986332160);
__storeI328($l3 + 2598, 0);
__storeI3216($l3 + 2596, 2);
__storeI32($l3 + 2592, 4287329380);
__storeI64($l3 + 2584, 4604930618986332160);
__storeI328($l3 + 2582, 0);
__storeI3216($l3 + 2580, 2);
__storeI32($l3 + 2576, 4287329380);
__storeI64($l3 + 2568, 4604930618986332160);
__storeI32($l3 + 2888, 4294571505);
do {
$t42 = F1042::run(($l3 + 552) & 0xFFFFFFFF);
$t43 = (($t42 & 1) === 0);
if ($t43) { break 1; }
__storeI64($l3 + 592, -4647714812233515008);
__storeI64($l3 + 584, -4647714812233515008);
__storeI64($l3 + 608, 0);
__storeI64($l3 + 600, 0);
__storeI64($l3 + 576, 4613937818241073152);
__storeI64($l3 + 568, 4613937818241073152);
__storeI64($l3 + 560, 4613937818241073152);
__storeI64($l3 + 552, 4613937818241073152);
} while (false);
$l4 = ($l3 + 48) & 0xFFFFFFFF;
$t44 = F934::run(($l3 + 1608) & 0xFFFFFFFF, $l2);
$t45 = ($t44 != (0.0));
if ($t45) { break 4; }
$t46 = F934::run(($l3 + 1680) & 0xFFFFFFFF, $l2);
$t47 = ($t46 != (0.0));
if ($t47) { break 4; }
__storeI64($l3 + 1680, 4620693217682128896);
__storeI328($l3 + 1672, 1);
__storeI64($l3 + 1664, 0);
__storeI64($l3 + 1656, 4615063718147915776);
__storeI328($l3 + 1648, 1);
__storeI64($l3 + 1640, 0);
__storeI64($l3 + 1632, 4620693217682128896);
__storeI328($l3 + 1624, 1);
__storeI64($l3 + 1616, 0);
__storeI64($l3 + 1608, 4615063718147915776);
$l4 = ($l3 + 48) & 0xFFFFFFFF;
break 3;
} while (false);
F41::run(1692954613, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1692954613, 125);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l4 + 1648, 1);
__storeI64($l4 + 1640, 0);
} while (false);
$t48 = F168::run($l0, $l4);
$l4 = $t48;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 5920) & 0xFFFFFFFF;
return $l4;
}
}
