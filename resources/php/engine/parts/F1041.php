<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1041 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 976) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
$t0 = ($l4 <= (0.25));
if ($t0) { break 1; }
$t1 = __loadI328U($l3 + 3);
$l6 = $t1;
$t2 = ($l6 === 0);
if ($t2) { break 1; }
$t3 = __loadF64($l1 + 16);
$l7 = $t3;
$t4 = ($l7 <= (0.0));
if ($t4) { break 1; }
$t5 = __loadF64($l1 + 24);
$l8 = $t5;
$t6 = ($l8 <= (0.0));
if ($t6) { break 1; }
$l9 = ($l5 + 80) & 0xFFFFFFFF;
__storeI64($l5 + 952, -4614027890233620562);
__storeI64($l5 + 944, -4615333934125558006);
__storeI64($l5 + 936, -4616820122002590269);
__storeI64($l5 + 928, -4618981849823728108);
__storeI64($l5 + 920, -4621413793622508175);
__storeI64($l5 + 912, -4625557105279689032);
__storeI64($l5 + 904, -4641950207923317637);
__storeI64($l5 + 896, 4596373779694328218);
__storeI64($l5 + 888, 4601237667291888353);
__storeI64($l5 + 880, 4603939827068310651);
__storeI64($l5 + 872, 4605921410904353669);
__storeI64($l5 + 864, 4607587742766480753);
__storeI64($l5 + 856, 4608668606677049672);
__storeI64($l5 + 848, 4609794506583892296);
__storeI64($l5 + 840, 4611010478483282330);
__storeI64($l5 + 832, 4612023788399440691);
__storeI64($l5 + 808, 4606557319171738383);
__storeI64($l5 + 800, 4606128576487212712);
__storeI64($l5 + 792, 4605595350291332045);
__storeI64($l5 + 784, 4604974754262680391);
__storeI64($l5 + 776, 4604274894880587016);
__storeI64($l5 + 768, 4603532701661996358);
__storeI64($l5 + 760, 4602750876766684840);
__storeI64($l5 + 752, 4601250277370844991);
__storeI64($l5 + 744, 4599746075095303245);
__storeI64($l5 + 736, 4598375179368731666);
__storeI64($l5 + 728, 4596190032829531501);
__storeI64($l5 + 720, 4594136391399450555);
__storeI64($l5 + 712, 4591279307795846713);
__storeI64($l5 + 704, 4588389798274925802);
__storeI64($l5 + 696, 4584801330091836991);
__storeI64($l5 + 688, 4580211261351620982);
__storeI64($l5 + 968, -4611123068473966592);
__storeI64($l5 + 960, -4612496666360314593);
__storeI64($l5 + 824, 4607182418800017408);
__storeI64($l5 + 816, 4606872571145654318);
$l10 = __fdiv(((float)$l6), (255.0));
$t7 = __loadI64($l0 + 16);
$l11 = $t7;
$t8 = __loadI64($l0 + 8);
$l12 = $t8;
$t9 = __loadI328U($l3 + 2);
$l13 = $t9;
$t10 = __loadI328U($l3 + 1);
$l14 = $t10;
$t11 = __loadI328U($l3);
$l15 = $t11;
$l16 = ($l5 + 672) & 0xFFFFFFFF;
$t12 = __loadF64($l1 + 8);
$l17 = $t12;
$t13 = __loadF64($l1);
$l18 = $t13;
$l19 = 0;
$l20 = 0.0;
break 2;
} while (false);
$t14 = __loadI32($l0);
$l6 = $t14;
do {
$t15 = __loadI64($l0 + 8);
$l19 = $t15;
$t16 = __loadI64($l0 + 16);
$l21 = $t16;
$t17 = __ltu64($l19, $l21);
if ($t17) { break 1; }
F68::run(($l5 + 24) & 0xFFFFFFFF, $l6, $l19, $l21, 584, 4114238433);
$t18 = __loadI32($l5 + 24);
$l6 = $t18;
$t19 = __loadI64($l5 + 32);
$l21 = $t19;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l21);
__storeI32($l0, $l6);
} while (false);
$l6 = ($l6 + (__mul32((($l19 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l6 + 40) & 0xFFFFFFFF, $l2, 64);
__storeI328($l6, 15);
__storeI64($l0 + 8, __add64($l19, 1));
$t20 = __loadI64($l1);
__storeI64($l6 + 8, $t20);
$t21 = __loadI64($l1 + 8);
__storeI64($l6 + 16, $t21);
$t22 = __loadI64($l1 + 16);
__storeI64($l6 + 24, $t22);
$t23 = __loadI64($l1 + 24);
__storeI64($l6 + 32, $t23);
$t24 = __loadI32($l3);
__storeI32($l6 + 104, $t24);
break 2;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = __add64($l19, -18);
$l22 = (1.0) - $l20;
$l6 = ($l19 & 0xFFFFFFFF);
$l1 = ((($l5 + 688) & 0xFFFFFFFF) + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = $l6;
$l19 = $l21;
$t25 = ($l19 === 0);
if ($t25) { break 5; }
$l23 = 0.5;
do {
$t26 = (((int)(($l20 < (0.999)))) === 0);
if ($t26) { break 1; }
$t27 = __loadF64($l1);
$l24 = $l10 * $t27;
$t28 = (((int)(($l24 > $l20))) === 0);
if ($t28) { break 1; }
$l23 = ((__fdiv(($l24 - $l20), $l22)) * (255.0)) + (0.5);
} while (false);
do {
$t29 = ($l10 < (0.999));
if ($t29) { break 1; }
$t30 = ($l19 === -1);
if ($t30) { break 3; }
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l6 = ($l3 + 1) & 0xFFFFFFFF;
$l21 = __add64($l19, 1);
$l24 = \floor(((($l23 > (255.0))) ? (255.0) : $l23));
$l25 = (($l23 < (0.0))) ? 0 : ((($l24 != $l24)) ? 0 : (__sat_u32((__fmin((__fmax($l24, (0.0))), (255.0))))));
$t31 = ($l25 === 0);
if ($t31) { continue 1; }
break;
}
$l19 = __add64($l19, 19);
break 2;
} while (false);
$l19 = __add64($l19, 19);
$l25 = 255;
} while (false);
$l20 = $l20 + ($l22 * (__fdiv(((float)($l25 & 255)), (255.0))));
$t32 = __loadF64((((($l5 + 832) & 0xFFFFFFFF) + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l23 = $l4 * $t32;
$l24 = $l23 + $l23;
$l22 = $l7 + $l24;
$t33 = (((int)(($l22 > (0.0)))) === 0);
if ($t33) { continue 1; }
$l24 = $l8 + $l24;
$t34 = (((int)(($l24 > (0.0)))) === 0);
if ($t34) { continue 1; }
$l26 = $l17 - $l23;
$l27 = $l18 - $l23;
$t35 = F1042::run($l2);
$l1 = $t35;
do {
do {
do {
$t36 = (((int)(($l23 > (0.0)))) === 0);
if ($t36) { break 1; }
$t37 = $l1 & 1;
if ($t37) { break 2; }
} while (false);
F1043::run(($l5 + 624) & 0xFFFFFFFF, $l2, $l23);
break 2;
} while (false);
__storeI64($l16, 0);
__storeI64($l16 + 8, 0);
__storeI64($l5 + 664, -4647714812233515008);
__storeI64($l5 + 656, -4647714812233515008);
$l23 = $l23 * (1.15);
__storeF64($l5 + 648, $l23);
__storeF64($l5 + 640, $l23);
__storeF64($l5 + 632, $l23);
__storeF64($l5 + 624, $l23);
} while (false);
F970::run($l9, ($l5 + 624) & 0xFFFFFFFF, $l22, $l24);
__storeI328($l5 + 147, $l25);
__storeI328($l5 + 146, $l13);
__storeI328($l5 + 145, $l14);
__storeI328($l5 + 144, $l15);
__storeF64($l5 + 72, $l24);
__storeF64($l5 + 64, $l22);
__storeF64($l5 + 56, $l26);
__storeF64($l5 + 48, $l27);
__storeI328($l5 + 40, 15);
$t38 = __loadI32($l0);
$l1 = $t38;
do {
$t39 = __ltu64($l12, $l11);
if ($t39) { break 1; }
F68::run(($l5 + 8) & 0xFFFFFFFF, $l1, $l12, $l11, 584, 4114238433);
$t40 = __loadI32($l5 + 8);
$l1 = $t40;
$t41 = __loadI64($l5 + 16);
$l11 = $t41;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l11);
__storeI32($l0, $l1);
} while (false);
__copy($__bloodpdfEngineM, ($l1 + (__mul32((($l12 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF, ($l5 + 40) & 0xFFFFFFFF, 584);
$l12 = __add64($l12, 1);
__storeI64($l0 + 8, $l12);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l5 + 976) & 0xFFFFFFFF;
}
}
