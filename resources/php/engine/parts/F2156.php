<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2156 {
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
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = ($l1 > 127);
if ($t0) { break 1; }
do {
$t1 = (((($l1 & 95) + 4294967231) & 0xFFFFFFFF) >= 26);
if ($t1) { break 1; }
$l3 = 1;
break 8;
} while (false);
$t2 = ((($l1 + 4294967248) & 0xFFFFFFFF) < 10);
if ($t2) { break 6; }
$t3 = ($l1 === 39);
if ($t3) { break 2; }
$t4 = ($l1 === 95);
if ($t4) { break 4; }
$l3 = (($l1 === 59)) ? 5 : (((($l1 & 125) === 44)) ? 5 : 0);
break 7;
} while (false);
$l3 = 0;
$t5 = ((($l1 + 4294959062) & 0xFFFFFFFF) < 5);
if ($t5) { break 7; }
$l4 = ($l1 + 4294959008) & 0xFFFFFFFF;
$t6 = ($l4 > 9);
if ($t6) { break 2; }
$t7 = ((((1 << ($l4 & 31)) & 0xFFFFFFFF) & 961) === 0);
if ($t7) { break 2; }
break 7;
} while (false);
$l3 = 4;
break 5;
} while (false);
$t8 = ((($l1 + 4294959092) & 0xFFFFFFFF) < 4);
if ($t8) { break 5; }
$t9 = ($l1 === 173);
if ($t9) { break 5; }
$t10 = ($l1 === 65279);
if ($t10) { break 5; }
$l4 = $l1 & 2097136;
$t11 = ($l4 === 65024);
if ($t11) { break 5; }
$t12 = ((($l1 + 4294049536) & 0xFFFFFFFF) < 240);
if ($t12) { break 5; }
$t13 = F80::run($l1);
$t14 = $t13 & 1;
if ($t14) { break 5; }
$l3 = 4;
do {
do {
$t15 = ($l1 + 4294902195) & 0xFFFFFFFF;
if ($t15 === 0) { break 3; } elseif ($t15 === 1) { break 3; } elseif ($t15 === 2) { break 3; } elseif ($t15 === 3) { break 4; } elseif ($t15 === 4) { break 2; } elseif ($t15 === 5) { break 6; } elseif ($t15 === 6) { break 2; } elseif ($t15 === 7) { break 4; } else { break 1; }
} while (false);
do {
$t16 = ($l1 + 4294959041) & 0xFFFFFFFF;
if ($t16 === 0) { break 3; } elseif ($t16 === 1) { break 3; } elseif ($t16 === 2) { break 2; } elseif ($t16 === 3) { break 2; } elseif ($t16 === 4) { break 2; } elseif ($t16 === 5) { break 4; } else { break 1; }
} while (false);
do {
$t17 = ($l1 + 4294902256) & 0xFFFFFFFF;
if ($t17 === 0) { break 4; } elseif ($t17 === 1) { break 2; } elseif ($t17 === 2) { break 2; } elseif ($t17 === 3) { break 6; } elseif ($t17 === 4) { break 4; } else { break 1; }
} while (false);
$t18 = ((($l1 + 4294965748) & 0xFFFFFFFF) < 2);
if ($t18) { break 3; }
$t19 = ((($l1 + 4294959080) & 0xFFFFFFFF) < 2);
if ($t19) { break 5; }
do {
$t20 = ($l1 + 4294959068) & 0xFFFFFFFF;
if ($t20 === 0) { break 6; } elseif ($t20 === 1) { break 2; } elseif ($t20 === 2) { break 2; } elseif ($t20 === 3) { break 6; } else { break 1; }
} while (false);
$t21 = ((($l1 + 4294902221) & 0xFFFFFFFF) < 2);
if ($t21) { break 2; }
$t22 = ($l1 === 183);
if ($t22) { break 5; }
$t23 = ($l1 === 894);
if ($t23) { break 3; }
$t24 = ($l1 === 903);
if ($t24) { break 5; }
$t25 = ($l1 === 1375);
if ($t25) { break 5; }
$t26 = ($l1 === 1417);
if ($t26) { break 3; }
$t27 = ($l1 === 1524);
if ($t27) { break 5; }
$t28 = ($l1 === 1644);
if ($t28) { break 3; }
$t29 = ($l1 === 2040);
if ($t29) { break 3; }
$t30 = ($l1 === 8239);
if ($t30) { break 2; }
$t31 = ($l1 === 8276);
if ($t31) { break 2; }
$t32 = ($l1 === 65287);
if ($t32) { break 5; }
$t33 = ($l1 === 65292);
if ($t33) { break 3; }
$t34 = ($l1 === 65307);
if ($t34) { break 3; }
$t35 = ($l1 === 65343);
if ($t35) { break 2; }
} while (false);
do {
$t36 = ((($l1 + 4294901990) & 0xFFFFFFFF) < 4294903622);
if ($t36) { break 1; }
$l3 = 1230704;
$l5 = 23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$t37 = ($l5 === 0);
if ($t37) { break 2; }
if (($addr = $l3) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l6 = $t38;
$l7 = ($l3 + 2) & 0xFFFFFFFF;
$l3 = $l7;
$t39 = ($l1 < $l6);
if ($t39) { continue 1; }
$l3 = $l7;
$t40 = ($l1 < (($l6 + 10) & 0xFFFFFFFF));
if ($t40) { break 5; }
continue 1;
}
} while (false);
$l3 = 0;
$t41 = (($l1 & 1966080) === 131072);
if ($t41) { break 4; }
$t42 = ((($l1 + 4294901914) & 0xFFFFFFFF) < 58);
if ($t42) { break 4; }
$t43 = ((($l1 + 4294903552) & 0xFFFFFFFF) < 512);
if ($t43) { break 4; }
$t44 = ((($l1 + 4294947328) & 0xFFFFFFFF) < 20992);
if ($t44) { break 4; }
$t45 = ((($l1 + 4294953984) & 0xFFFFFFFF) < 6592);
if ($t45) { break 4; }
$t46 = ($l4 === 12784);
if ($t46) { break 4; }
$t47 = ((($l1 + 4294954944) & 0xFFFFFFFF) < 192);
if ($t47) { break 4; }
$t48 = ((($l1 + 4294954952) & 0xFFFFFFFF) < 5);
if ($t48) { break 4; }
$t49 = ((($l1 + 4294954959) & 0xFFFFFFFF) < 5);
if ($t49) { break 4; }
$t50 = ((($l1 + 4294955003) & 0xFFFFFFFF) < 3);
if ($t50) { break 4; }
$t51 = ((($l1 + 4294954975) & 0xFFFFFFFF) < 9);
if ($t51) { break 4; }
do {
do {
$t52 = ($l1 > 191);
if ($t52) { break 1; }
$l3 = ((__shru64(297241973452963840, ((($l1 + 4294967168) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t53 = ($l1 > 255);
if ($t53) { break 1; }
$l3 = ((__shru64(-36028797027352577, ((($l1 + 4294967104) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
break 2;
} while (false);
$l3 = 0;
$t54 = ($l1 > 261183);
if ($t54) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, 1853);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, 1065480);
$t55 = F2159::run(($l2 + 8) & 0xFFFFFFFF, $l1);
$l3 = $t55;
} while (false);
$l3 = $l3 & 1;
break 4;
} while (false);
$l3 = 3;
break 3;
} while (false);
$l3 = 5;
break 2;
} while (false);
$l3 = 2;
} while (false);
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t56 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t56;
$l4 = $l1 & 7;
__storeI328($l0, ((($l4 === 1)) ? 8 : 0) | $l3);
$l3 = ((int)(($l3 === 1))) & (((int)(((($l4 + 4294967292) & 0xFFFFFFFF) < 4294967293))) & ((int)((($l1 & 15) !== 12))));
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l3;
}
}
