<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F920 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
do {
$t0 = ($l1 !== $l3);
if ($t0) { break 1; }
$l4 = 1;
do {
do {
do {
$t1 = __ltu64(1, $l1);
if ($t1) { break 1; }
$t2 = ($l1 & 0xFFFFFFFF);
if ($t2 === 0) { break 3; } elseif ($t2 === 1) { break 2; } else { break 3; }
} while (false);
$t3 = ($l1 === 0);
if ($t3) { break 2; }
$l4 = $l0;
$l5 = $l2;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = __add64($l3, 128);
$t4 = !__ltu64($l1, $l6);
if ($t4) { break 1; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = __add64($l3, 32);
$t5 = !__ltu64($l1, $l6);
if ($t5) { break 1; }
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = __add64($l3, 16);
$t6 = __ltu64($l1, $l6);
if ($t6) { break 2; }
$l7 = 0;
$l3 = 16;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l3 === 0);
if ($t7) { break 2; }
$t8 = __loadI328U((($l4 + $l8) & 0xFFFFFFFF));
$t9 = __loadI328U((($l5 + $l8) & 0xFFFFFFFF));
$l7 = $l7 | ((int)(($t8 !== $t9)));
$l3 = __add64($l3, -1);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l4 = ($l4 + 16) & 0xFFFFFFFF;
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l3 = $l6;
$t10 = (($l7 & 255) === 0);
if ($t10) { continue 1; }
break 9;
}
} while (false);
$l6 = 8;
do {
$l9 = $l3 | 8;
$t11 = __ltu64($l1, $l9);
if ($t11) { break 1; }
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = ($l6 === 0);
if ($t12) { break 2; }
$l6 = __add64($l6, -1);
$t13 = __loadI328U($l4);
$t14 = __loadI328U($l5);
$l8 = $l8 | ((int)(($t13 !== $t14)));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l3 = $l9;
$t15 = $l8 & 255;
if ($t15) { break 8; }
} while (false);
$l6 = 4;
do {
do {
$l9 = __add64($l3, 4);
$t16 = !__ltu64($l1, $l9);
if ($t16) { break 1; }
$l9 = $l3;
break 2;
} while (false);
$l5 = ($l3 & 0xFFFFFFFF);
$l4 = ($l2 + $l5) & 0xFFFFFFFF;
$l5 = ($l0 + $l5) & 0xFFFFFFFF;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = ($l6 === 0);
if ($t17) { break 2; }
$l6 = __add64($l6, -1);
$t18 = __loadI328U($l5);
$t19 = __loadI328U($l4);
$l8 = $l8 | ((int)(($t18 !== $t19)));
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t20 = $l8 & 255;
if ($t20) { break 8; }
} while (false);
$l3 = __sub64($l1, $l9);
$l3 = (__ltu64($l1, $l3)) ? 0 : $l3;
$l4 = ($l9 & 0xFFFFFFFF);
$l5 = ($l0 + $l4) & 0xFFFFFFFF;
$l8 = ($l2 + $l4) & 0xFFFFFFFF;
$l4 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l3 === 0);
if ($t21) { break 7; }
$l3 = __add64($l3, -1);
$t22 = __loadI328U($l8);
$l7 = $t22;
$t23 = __loadI328U($l5);
$l10 = $t23;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$t24 = ($l10 !== $l7);
if ($t24) { break 8; }
continue 1;
}
} while (false);
$l7 = 0;
$l3 = 32;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l3 === 0);
if ($t25) { break 2; }
$t26 = __loadI328U((($l4 + $l8) & 0xFFFFFFFF));
$t27 = __loadI328U((($l5 + $l8) & 0xFFFFFFFF));
$l7 = $l7 | ((int)(($t26 !== $t27)));
$l3 = __add64($l3, -1);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l4 = ($l4 + 32) & 0xFFFFFFFF;
$l5 = ($l5 + 32) & 0xFFFFFFFF;
$l3 = $l6;
$t28 = (($l7 & 255) === 0);
if ($t28) { continue 1; }
break 6;
}
} while (false);
$l7 = 0;
$l3 = 32;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t29 = ($l3 !== 0);
if ($t29) { break 1; }
$l10 = 0;
$l8 = 32;
$l3 = 32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t30 = ($l3 !== 0);
if ($t30) { break 1; }
$l11 = 0;
$l8 = 64;
$l3 = 32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t31 = ($l3 !== 0);
if ($t31) { break 1; }
$l12 = 0;
$l8 = 96;
$l3 = 32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t32 = ($l3 === 0);
if ($t32) { break 2; }
$t33 = __loadI328U((($l4 + $l8) & 0xFFFFFFFF));
$t34 = __loadI328U((($l5 + $l8) & 0xFFFFFFFF));
$l12 = $l12 | ((int)(($t33 !== $t34)));
$l3 = __add64($l3, -1);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l4 = ($l4 + 128) & 0xFFFFFFFF;
$l5 = ($l5 + 128) & 0xFFFFFFFF;
$l3 = $l6;
$t35 = ((((($l10 | $l7) | $l11) | $l12) & 255) === 0);
if ($t35) { continue 7; }
break 10;
} while (false);
$t36 = __loadI328U((($l4 + $l8) & 0xFFFFFFFF));
$t37 = __loadI328U((($l5 + $l8) & 0xFFFFFFFF));
$l11 = $l11 | ((int)(($t36 !== $t37)));
$l3 = __add64($l3, -1);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t38 = __loadI328U((($l4 + $l8) & 0xFFFFFFFF));
$t39 = __loadI328U((($l5 + $l8) & 0xFFFFFFFF));
$l10 = $l10 | ((int)(($t38 !== $t39)));
$l3 = __add64($l3, -1);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t40 = __loadI328U((($l4 + $l8) & 0xFFFFFFFF));
$t41 = __loadI328U((($l5 + $l8) & 0xFFFFFFFF));
$l7 = $l7 | ((int)(($t40 !== $t41)));
$l3 = __add64($l3, -1);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$t42 = __loadI328U($l0);
$t43 = __loadI328U($l2);
$l4 = (int)(($t42 === $t43));
} while (false);
$s0 = $l4;
return $s0;
} while (false);
return 0;
}
}
