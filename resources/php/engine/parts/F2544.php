<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2544 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l1 = 0;
do {
$t0 = __loadI32($l0 + 544);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 448);
$l2 = $t2;
$t3 = !__ltu64(1, $l2);
if ($t3) { break 1; }
$t4 = F2533::run($l0);
$l3 = $t4;
do {
do {
do {
do {
do {
$t5 = __loadI64($l0 + 280);
$l4 = $t5;
$t6 = !__ltu64($l3, $l4);
if ($t6) { break 1; }
$t7 = __loadI32($l0 + 272);
$l5 = $t7;
$l3 = ($l5 + (__mul32($l3, 28))) & 0xFFFFFFFF;
$t8 = __loadI328U($l3 + 26);
$t9 = ($t8 !== 1);
if ($t9) { break 6; }
$t10 = __loadI64($l0 + 400);
$l6 = $t10;
$t11 = __loadI3216U($l3 + 24);
$l3 = $t11;
$t12 = !__ltu64($l3, $l6);
if ($t12) { break 2; }
$t13 = __loadI32($l0 + 392);
$l7 = $t13;
$l3 = ($l7 + (__mul32($l3, 24))) & 0xFFFFFFFF;
$t14 = __loadI64($l3 + 16);
$l8 = $t14;
$t15 = __loadI64($l3 + 8);
$l9 = (int)(($l8 < -6917529027641081856));
$l8 = __add64((($l9) ? ((__shru64($l8, 56)) & 31) : $t15), -2);
$t16 = __ltu64(3, $l8);
if ($t16) { break 6; }
$t17 = __loadI32($l3);
$l3 = ($l9) ? $l3 : $t17;
do {
do {
do {
$t18 = ($l8 & 0xFFFFFFFF);
if ($t18 === 0) { break 1; } elseif ($t18 === 1) { break 9; } elseif ($t18 === 2) { break 9; } elseif ($t18 === 3) { break 2; } else { break 1; }
} while (false);
$t19 = __loadI6416U($l3);
$t20 = ($t19 === 29300);
if ($t20) { break 2; }
break 8;
} while (false);
$t21 = __loadI6432U((($l3 + 1) & 0xFFFFFFFF));
$t22 = __loadI6432U($l3);
$l8 = ($t21 << (32 & 63)) | $t22;
$t23 = ($l8 === 7233173975518767220);
if ($t23) { break 1; }
$t24 = ($l8 === 7308324465885208948);
if ($t24) { break 1; }
$t25 = ($l8 === 8747238844642845300);
if ($t25) { break 1; }
$t26 = ($l8 !== 8390047116561442420);
if ($t26) { break 7; }
} while (false);
$l9 = ((((($l2 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l8 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l8 < 2);
if ($t27) { break 7; }
$l8 = __add64($l8, -1);
$t28 = !__ltu64($l8, $l2);
if ($t28) { break 4; }
$t29 = __loadI32($l0 + 440);
$t30 = __loadI32((($t29 + $l9) & 0xFFFFFFFF));
$l3 = $t30;
$l10 = $l3;
$t31 = !__ltu64($l10, $l4);
if ($t31) { break 5; }
$t32 = __loadI3216U((((($l5 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l3 = $t32;
$t33 = !__ltu64($l3, $l6);
if ($t33) { break 6; }
do {
$l3 = ($l7 + (__mul32($l3, 24))) & 0xFFFFFFFF;
$t34 = __loadI64($l3 + 16);
$l11 = $t34;
$t35 = __loadI64($l3 + 8);
$l12 = (int)(($l11 < -6917529027641081856));
$l11 = __add64((($l12) ? ((__shru64($l11, 56)) & 31) : $t35), -3);
$t36 = __ltu64(5, $l11);
if ($t36) { break 1; }
$t37 = __loadI32($l3);
$l3 = ($l12) ? $l3 : $t37;
do {
do {
do {
do {
$t38 = ($l11 & 0xFFFFFFFF);
if ($t38 === 0) { break 3; } elseif ($t38 === 1) { break 4; } elseif ($t38 === 2) { break 1; } elseif ($t38 === 3) { break 5; } elseif ($t38 === 4) { break 5; } elseif ($t38 === 5) { break 2; } else { break 3; }
} while (false);
$t39 = F21::run($l3, 1058726, 5);
$t40 = $t39;
if ($t40) { break 4; }
$l1 = ($l10 << (32 & 63)) | 1;
break 11;
} while (false);
$t41 = __loadI64($l3);
$t42 = ($t41 === 7310575213499737460);
if ($t42) { break 10; }
break 3;
} while (false);
$t43 = F21::run($l3, 1056717, 3);
$t44 = ($t43 === 0);
if ($t44) { break 9; }
break 2;
} while (false);
$t45 = __loadI32($l3);
$t46 = ($t45 === 1752457581);
if ($t46) { break 8; }
} while (false);
$l9 = ($l9 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1661093569, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1661093569, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1661093569, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1661093569, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1661093569, 90);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l1;
}
}
