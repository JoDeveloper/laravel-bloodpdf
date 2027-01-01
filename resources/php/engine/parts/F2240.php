<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2240 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0.0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l8 = ($__bloodpdfEngineG0 - 49616) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__fill($__bloodpdfEngineM, ($l8 + 48584) & 0xFFFFFFFF, 0, 688);
__fill($__bloodpdfEngineM, ($l8 + 48416) & 0xFFFFFFFF, 0, 168);
__fill($__bloodpdfEngineM, ($l8 + 38280) & 0xFFFFFFFF, 0, 5352);
__fill($__bloodpdfEngineM, ($l8 + 24848) & 0xFFFFFFFF, 0, 568);
__fill($__bloodpdfEngineM, ($l8 + 20272) & 0xFFFFFFFF, 0, 568);
__fill($__bloodpdfEngineM, ($l8 + 11793) & 0xFFFFFFFF, 0, 2535);
__fill($__bloodpdfEngineM, ($l8 + 11569) & 0xFFFFFFFF, 0, 224);
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l0 + 7673) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1) { break 1; }
$l9 = ($l8 + 45040) & 0xFFFFFFFF;
$l10 = ($l8 + 45096) & 0xFFFFFFFF;
$l2 = ($l8 + 43968) & 0xFFFFFFFF;
$l11 = ($l8 + 44912) & 0xFFFFFFFF;
$l12 = ($l8 + 44784) & 0xFFFFFFFF;
$l13 = ($l8 + 44656) & 0xFFFFFFFF;
$l14 = ($l8 + 44528) & 0xFFFFFFFF;
$l15 = ($l8 + 44400) & 0xFFFFFFFF;
$l16 = ($l8 + 44272) & 0xFFFFFFFF;
$l17 = ($l8 + 44144) & 0xFFFFFFFF;
$l18 = ($l8 + 45072) & 0xFFFFFFFF;
__storeI64($l8 + 49288, 0);
__storeI64($l8 + 49280, 0);
__storeI64($l8 + 49272, 0);
if (($addr = $l0 + 5416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t2;
if (($addr = $l0 + 5424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t3;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l20 === 0);
if ($t4) { break 2; }
if (($addr = $l19 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t5;
__storeI64($l8 + 14344, $l21);
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 14336, $t6);
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 14328, $t7);
do {
do {
$t8 = ($l21 > 0);
if ($t8) { break 1; }
$t9 = ($l21 !== -5764607523034234880);
if ($t9) { break 2; }
} while (false);
F73::run(($l8 + 14328) & 0xFFFFFFFF);
} while (false);
$t10 = F74::run(($l8 + 49272) & 0xFFFFFFFF, 24, 551279577);
$l3 = $t10;
if (($addr = $l8 + 14344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t11);
if (($addr = $l8 + 14336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t12);
if (($addr = $l8 + 14328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t13);
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1));
$l19 = ($l19 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l22 = ($l0 + 6688) & 0xFFFFFFFF;
F351::run(($l8 + 48584) & 0xFFFFFFFF, ($l8 + 49272) & 0xFFFFFFFF, $l22, ($l0 + 5704) & 0xFFFFFFFF);
$l19 = ((($l8 + 48584) & 0xFFFFFFFF) + 464) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 48416) & 0xFFFFFFFF, $l19, 168);
if (($addr = $l8 + 49232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t14;
if (($addr = $l8 + 49224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t15;
if (($addr = $l8 + 49216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t16;
if (($addr = $l8 + 49248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t17;
if (($addr = $l8 + 49240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t18;
if (($addr = $l8 + 49256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t19;
if (($addr = $l8 + 49264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t20;
__fill($__bloodpdfEngineM, $l19, 0, 224);
__copy($__bloodpdfEngineM, ($l8 + 48248) & 0xFFFFFFFF, ($l8 + 48416) & 0xFFFFFFFF, 168);
__fill($__bloodpdfEngineM, ($l8 + 48416) & 0xFFFFFFFF, 0, 168);
if (($addr = $l0 + 5272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 5280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t22;
F639::run(($l8 + 152) & 0xFFFFFFFF, (($l27 === 0)) ? 1298688 : $t21, $l27);
__storeI64($l8 + 48208, 0);
__storeI64($l8 + 48216, 0);
__storeI64($l8 + 48224, 0);
if (($addr = $l8 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 48176, $t23);
if (($addr = $l8 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 48168, $t24);
if (($addr = $l8 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 48160, $t25);
if (($addr = $l0 + 5176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 48112, $t26);
if (($addr = $l0 + 5184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 48120, $t27);
if (($addr = $l0 + 5192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 48128, $t28);
F2281::run(((($l8 + 47968) & 0xFFFFFFFF) + 144) & 0xFFFFFFFF);
if (($addr = $l0 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 48152, $t29);
if (($addr = $l0 + 5256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 48144, $t30);
if (($addr = $l0 + 5248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 48136, $t31);
F2282::run(((($l8 + 47968) & 0xFFFFFFFF) + 168) & 0xFFFFFFFF);
if (($addr = $l0 + 5312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 48200, $t32);
if (($addr = $l0 + 5304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 48192, $t33);
if (($addr = $l0 + 5296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 48184, $t34);
F994::run(($l8 + 48184) & 0xFFFFFFFF);
$l28 = ($l0 + 4904) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 47968) & 0xFFFFFFFF, $l28, 144);
F368::run(($l8 + 47968) & 0xFFFFFFFF);
__storeI64($l8 + 48232, 4625196817309499392);
__storeI64($l8 + 48240, -4294967296);
$l29 = ($l0 + 7576) & 0xFFFFFFFF;
F384::run($l22, ($l8 + 48248) & 0xFFFFFFFF, $l6, $l29);
if (($addr = $l6 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 6961) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
F294::run($t35, $t36, (int)(($t37 !== 0)));
if (($addr = $l0 + 6961) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t38;
__storeI328($l6 + 96, (int)(($l19 !== 0)));
if (($addr = $l6 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F295::run($t39, $t40, 236 >> ($l19 & 31));
F367::run(($l8 + 7928) & 0xFFFFFFFF, ($l8 + 47968) & 0xFFFFFFFF, $l22);
$l30 = ($l0 + 7200) & 0xFFFFFFFF;
F2279::run($l30);
__copy($__bloodpdfEngineM, $l30, ($l8 + 7928) & 0xFFFFFFFF, 144);
__storeF64($l0 + 7656, $l26);
__storeF64($l0 + 7648, $l25);
__copy($__bloodpdfEngineM, ($l8 + 7928) & 0xFFFFFFFF, ($l8 + 48584) & 0xFFFFFFFF, 464);
__fill($__bloodpdfEngineM, ($l8 + 48584) & 0xFFFFFFFF, 0, 464);
F2242::run(($l8 + 45128) & 0xFFFFFFFF, ($l8 + 48248) & 0xFFFFFFFF, $l24, $l23, ($l8 + 7928) & 0xFFFFFFFF);
F2283::run(($l8 + 45128) & 0xFFFFFFFF, $l28, $l1, $l4);
F281::run(($l8 + 7928) & 0xFFFFFFFF, $l6);
if (($addr = $l8 + 47368) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 47376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 47384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2112::run($t41, $t42, $t43);
if (($addr = $l8 + 7952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 47392, $t44);
if (($addr = $l8 + 7944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 47384, $t45);
if (($addr = $l8 + 7936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 47376, $t46);
if (($addr = $l8 + 7928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 47368, $t47);
F2243::run(($l8 + 45128) & 0xFFFFFFFF, ($l8 + 47968) & 0xFFFFFFFF);
F344::run($l3, $l21, $l20);
if (($addr = $l8 + 45848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 45856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 47424) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 47432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t51;
F388::run(($l8 + 48248) & 0xFFFFFFFF, ($l8 + 47968) & 0xFFFFFFFF, $t48, $t49, (($l20 === 0)) ? 1298688 : $t50, $l20);
__storeI32($l8 + 47960, 4294967295);
if (($addr = $l8 + 48248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 48256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 48264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F366::run($t52, $t53, $t54);
__storeI64($l8 + 48264, 0);
__storeI64($l8 + 48256, 0);
__storeI64($l8 + 48248, 0);
F437::run(($l8 + 7928) & 0xFFFFFFFF);
$l19 = ((($l8 + 45128) & 0xFFFFFFFF) + 464) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 43656) & 0xFFFFFFFF, $l19, 312);
__copy($__bloodpdfEngineM, $l19, ($l8 + 7928) & 0xFFFFFFFF, 312);
if (($addr = $l8 + 47440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 16, $t55);
if (($addr = $l8 + 47432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 8, $t56);
if (($addr = $l8 + 47424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18, $t57);
__storeI64($l8 + 47424, 0);
__storeI64($l8 + 47432, 0);
__storeI64($l8 + 47440, 0);
$l31 = ($l8 + 46344) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l17, $l31, 128);
__fill($__bloodpdfEngineM, $l31, 0, 128);
$l32 = ($l8 + 46472) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l16, $l32, 128);
__fill($__bloodpdfEngineM, $l32, 0, 128);
$l19 = ($l8 + 46600) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l15, $l19, 128);
__fill($__bloodpdfEngineM, $l19, 0, 128);
$l19 = ($l8 + 46728) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l14, $l19, 128);
__fill($__bloodpdfEngineM, $l19, 0, 128);
$l19 = ($l8 + 46856) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l13, $l19, 128);
__fill($__bloodpdfEngineM, $l19, 0, 128);
$l19 = ($l8 + 46984) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l12, $l19, 128);
__fill($__bloodpdfEngineM, $l19, 0, 128);
$l19 = ($l8 + 47112) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l11, $l19, 128);
__fill($__bloodpdfEngineM, $l19, 0, 128);
__copy($__bloodpdfEngineM, $l2, ($l8 + 46168) & 0xFFFFFFFF, 176);
$l19 = ($l8 + 47368) & 0xFFFFFFFF;
do {
if (($addr = $l8 + 43968) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t58 = \ord($__bloodpdfEngineM[$addr]);
$t59 = ($t58 !== 1);
if ($t59) { break 1; }
F2284::run($l2);
} while (false);
if (($addr = $l8 + 47416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t60);
if (($addr = $l8 + 47408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t61);
if (($addr = $l8 + 47400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t62);
F2285::run($l10);
if (($addr = $l19 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 24, $t63);
if (($addr = $l19 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t64);
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t65);
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t66);
F2107::run($l9);
if (($addr = $l8 + 47928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 45120, $t67);
if (($addr = $l8 + 43912) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 43920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t70 = F391::run($t68, $t69);
$l33 = $t70;
do {
if (($addr = $l0 + 6960) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t71 = \ord($__bloodpdfEngineM[$addr]);
$t72 = ($t71 !== 1);
if ($t72) { break 1; }
F350::run(($l8 + 7928) & 0xFFFFFFFF);
$l19 = ($l0 + 7448) & 0xFFFFFFFF;
F2244::run($l19);
__copy($__bloodpdfEngineM, $l19, ($l8 + 7928) & 0xFFFFFFFF, 48);
if (($addr = $l8 + 45072) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 45080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t74;
F663::run($l19, ($l8 + 47968) & 0xFFFFFFFF, 0, ($l8 + 43656) & 0xFFFFFFFF, (($l20 === 0)) ? 1298688 : $t73, $l20);
} while (false);
$t75 = (($l4 & 1) === 0);
if ($t75) { break 2; }
__storeI64($l8 + 7928, 0);
__storeI64($l8 + 7936, 0);
__storeI64($l8 + 7944, 0);
if (($addr = $l0 + 5656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t76;
if (($addr = $l0 + 5568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t77;
if (($addr = $l0 + 5560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t78;
if (($addr = $l0 + 5576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t79;
__storeI64($l8 + 49456, 0);
__storeI64($l8 + 49448, 0);
__storeI64($l8 + 49440, 0);
$l14 = ($l0 + 5560) & 0xFFFFFFFF;
$l3 = (int)(($l21 < -6917529027641081856));
$l18 = ($l3) ? $l14 : $l19;
$l34 = ($l18 + 7) & 0xFFFFFFFF;
$l35 = ($l18 + 1) & 0xFFFFFFFF;
$l11 = ($l18 + 4) & 0xFFFFFFFF;
$l21 = ($l3) ? (((($l21 >> 56) & 255)) & 31) : $l27;
$l36 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$l37 = 1;
$l38 = 0;
$l15 = 0;
$l17 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = $l15 ^ 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = (int)(($l12 === 0));
$l10 = $l13 & $l16;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t80 = !(($l20 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t80) { break 2; }
$l9 = ($l20 & 0xFFFFFFFF);
$l19 = ($l18 + $l9) & 0xFFFFFFFF;
if (($addr = $l19) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t81 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t81;
$l3 = __s8_32($l2 & 255);
do {
do {
$t82 = ($l10 === 0);
if ($t82) { break 1; }
do {
$t83 = ($l3 === 60);
if ($t83) { break 1; }
$l19 = ($l35 + $l9) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = 0;
do {
$t84 = ($l36 !== $l20);
if ($t84) { break 1; }
$l20 = $l21;
continue 14;
} while (false);
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
if (($addr = $l19) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t85 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t85;
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$t86 = ($l3 === 60);
if ($t86) { continue 13; }
continue 1;
}
} while (false);
do {
$l27 = (\is_int($v64 = $l20 + 4) ? $v64 : __add64($l20, 4));
$t87 = (($l21 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t87) { break 1; }
$t88 = __loadI328U((($l19 + 1) & 0xFFFFFFFF));
$t89 = ($t88 !== 116);
if ($t89) { break 1; }
$t90 = __loadI328U((($l19 + 3) & 0xFFFFFFFF));
$t91 = ($t90 !== 62);
if ($t91) { break 1; }
do {
$t92 = __loadI328U((($l19 + 2) & 0xFFFFFFFF));
$l3 = $t92;
$t93 = ($l3 + 4294967196) & 0xFFFFFFFF;
if ($t93 === 0) { break 7; } elseif ($t93 === 1) { break 2; } elseif ($t93 === 2) { break 2; } elseif ($t93 === 3) { break 2; } elseif ($t93 === 4) { break 7; } else { break 1; }
} while (false);
$t94 = ($l3 === 114);
if ($t94) { break 11; }
} while (false);
$l27 = (\is_int($v64 = $l20 + 5) ? $v64 : __add64($l20, 5));
$t95 = (($l21 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t95) { break 2; }
$t96 = F2286::run($l14, $l20, 1217392);
$t97 = (($t96 & 1) === 0);
if ($t97) { break 2; }
$l17 = 0;
$l12 = 0;
$l20 = $l27;
continue 11;
} while (false);
$t98 = ($l3 !== 60);
if ($t98) { break 5; }
} while (false);
$l27 = (\is_int($v64 = $l20 + 3) ? $v64 : __add64($l20, 3));
$t99 = !(($l27 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t99) { break 5; }
$t100 = __loadI328U((($l19 + 1) & 0xFFFFFFFF));
$t101 = ($t100 !== 33);
if ($t101) { break 5; }
$t102 = __loadI328U((($l19 + 2) & 0xFFFFFFFF));
$t103 = ($t102 !== 45);
if ($t103) { break 5; }
$t104 = __loadI328U((($l18 + (($l27 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t105 = ($t104 !== 45);
if ($t105) { break 5; }
$l27 = (\is_int($v64 = $l20 + 6) ? $v64 : __add64($l20, 6));
$l27 = __add64((((($l27 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? $l21 : $l27), -2);
$l20 = (\is_int($v64 = $l20 + 4) ? $v64 : __add64($l20, 4));
$l19 = ($l11 + $l9) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t106 = !__ltu64(((\is_int($v64 = $l20 + 2) ? $v64 : __add64($l20, 2))), $l21);
if ($t106) { break 1; }
if (($addr = $l19) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t107 = \ord($__bloodpdfEngineM[$addr]);
$t108 = ($t107 !== 45);
if ($t108) { break 2; }
$t109 = __loadI328U((($l19 + 1) & 0xFFFFFFFF));
$t110 = ($t109 !== 45);
if ($t110) { break 2; }
$t111 = __loadI328U((($l19 + 2) & 0xFFFFFFFF));
$t112 = ($t111 !== 62);
if ($t112) { break 2; }
$l27 = $l20;
} while (false);
$l20 = (\is_int($v64 = $l27 + 3) ? $v64 : __add64($l27, 3));
$l20 = ((($l20 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? $l20 : $l21;
continue 3;
} while (false);
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
continue 1;
}
break;
}
} while (false);
if (($addr = $l8 + 49456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t114 = ($t113 === 0);
if ($t114) { break 5; }
break 4;
} while (false);
$l15 = 1;
$l37 = 1;
$l17 = 1;
$l12 = 0;
$l20 = $l27;
continue 7;
} while (false);
do {
do {
$t115 = (($l15 & $l16) === 0);
if ($t115) { break 1; }
do {
if (($addr = $l8 + 49448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t116;
$t117 = ($l39 !== 0);
if ($t117) { break 1; }
$t118 = ($l37 !== 1);
if ($t118) { break 1; }
$t119 = ((63 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t119) { break 1; }
$l27 = 0;
$l9 = $l19;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l40 = (\is_int($v64 = $l20 + $l27) ? $v64 : __add64($l20, $l27));
$t120 = !(($l40 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t120) { break 2; }
$t121 = ((511 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t121) { break 2; }
do {
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t122 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t122;
$t123 = ($l10 > 13);
if ($t123) { break 1; }
$t124 = ((1 << ($l10 & 31)) & 0xFFFFFFFF) & 9728;
if ($t124) { break 3; }
} while (false);
$t125 = ($l10 === 60);
if ($t125) { break 2; }
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1));
continue 1;
}
} while (false);
$l41 = (\is_int($v64 = $l40 + 5) ? $v64 : __add64($l40, 5));
$t126 = (($l21 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t126) { break 1; }
$l9 = ($l18 + (($l40 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t127 = \ord($__bloodpdfEngineM[$addr]);
$t128 = ($t127 !== 60);
if ($t128) { break 1; }
$t129 = __loadI328U((($l9 + 1) & 0xFFFFFFFF));
$t130 = ($t129 !== 47);
if ($t130) { break 1; }
$t131 = __loadI328U((($l9 + 2) & 0xFFFFFFFF));
$t132 = ($t131 !== 116);
if ($t132) { break 1; }
do {
$t133 = __loadI328U((($l9 + 3) & 0xFFFFFFFF));
$t134 = ($t133 + 4294967196) & 0xFFFFFFFF;
if ($t134 === 0) { break 1; } elseif ($t134 === 1) { break 2; } elseif ($t134 === 2) { break 2; } elseif ($t134 === 3) { break 2; } elseif ($t134 === 4) { break 1; } else { break 2; }
} while (false);
$t135 = __loadI328U((($l9 + 4) & 0xFFFFFFFF));
$t136 = ($t135 !== 62);
if ($t136) { break 1; }
$t137 = (($l3 >= 0x80000000 ? $l3 - 0x100000000 : $l3) <= __s32(4294967231));
if ($t137) { break 3; }
__storeI64($l8 + 49312, -5764607523034234880);
__storeI64($l8 + 49304, $l27);
$l15 = 0;
__storeI32($l8 + 49300, 0);
__storeI32($l8 + 49296, $l19);
F520::run(($l8 + 7928) & 0xFFFFFFFF, $l38, ($l8 + 49296) & 0xFFFFFFFF);
$l37 = 1;
$l38 = (\is_int($v64 = $l38 + 1) ? $v64 : __add64($l38, 1));
$l12 = 0;
$l20 = $l41;
continue 9;
} while (false);
$t138 = ((511 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t138) { break 1; }
do {
$t139 = ($l2 > 13);
if ($t139) { break 1; }
$t140 = ((((1 << ($l2 & 31)) & 0xFFFFFFFF) & 9728) === 0);
if ($t140) { break 1; }
$l3 = 32;
} while (false);
F99::run(($l8 + 49440) & 0xFFFFFFFF, $l3);
} while (false);
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
continue 7;
} while (false);
F52::run(1352471565, 848);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = 1;
do {
$l39 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$t141 = !(($l39 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t141) { break 1; }
$t142 = __loadI328U((($l18 + (($l39 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l2 = (int)(($t142 !== 47));
$l39 = ($l2) ? $l39 : ((\is_int($v64 = $l20 + 2) ? $v64 : __add64($l20, 2)));
} while (false);
$l27 = (\is_int($v64 = 0 - $l39) ? $v64 : __sub64(0, $l39));
$l40 = ((($l39 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? $l21 : $l39;
$l41 = (\is_int($v64 = 0 - $l40) ? $v64 : __sub64(0, $l40));
$l20 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t143 = ($l20 === $l40);
if ($t143) { break 1; }
$t144 = __loadI328U((($l18 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t145 = F2287::run($t144);
$t146 = $t145 & 1;
if ($t146) { break 2; }
$l41 = $l27;
$l40 = $l20;
} while (false);
$l20 = ((($l40 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? $l21 : $l40;
$l13 = ($l40 & 0xFFFFFFFF);
$l19 = ($l18 + $l13) & 0xFFFFFFFF;
$l3 = 0;
$l27 = $l40;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t147 = ($l20 === $l27);
if ($t147) { break 1; }
if (($addr = $l19) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t148 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t148;
do {
$l10 = $l3 & 255;
$t149 = ($l10 === 0);
if ($t149) { break 1; }
$l3 = (($l9 === $l10)) ? 0 : $l3;
break 6;
} while (false);
$t150 = ($l9 === 34);
if ($t150) { break 4; }
$t151 = ($l9 === 39);
if ($t151) { break 4; }
$t152 = ($l9 !== 62);
if ($t152) { break 2; }
$l20 = (\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1));
} while (false);
$t153 = ($l39 === $l21);
if ($t153) { break 2; }
$t154 = __loadI328S((($l18 + (($l39 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t155 = (($t154 >= 0x80000000 ? $t154 - 0x100000000 : $t154) > __s32(4294967231));
if ($t155) { break 2; }
F52::run(1352471565, 378);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 0;
break 3;
} while (false);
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
do {
do {
do {
$l3 = (int)(($l40 === $l21));
$t156 = $l3;
if ($t156) { break 1; }
$t157 = __loadI328S((($l18 + $l13) & 0xFFFFFFFF));
$t158 = (($t157 >= 0x80000000 ? $t157 - 0x100000000 : $t157) <= __s32(4294967231));
if ($t158) { break 2; }
} while (false);
$l19 = ($l18 + (($l39 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
do {
$l27 = (\is_int($v64 = $l40 - $l39) ? $v64 : __sub64($l40, $l39));
$t159 = ($l27 === 5);
if ($t159) { break 1; }
$t160 = $l12;
if ($t160) { continue 25; }
$t161 = ($l27 === 2);
if ($t161) { break 2; }
$l10 = 0;
break 5;
} while (false);
__storeI64($l8 + 11168, -5764607523034234880);
__storeI64($l8 + 11160, 5);
__storeI32($l8 + 11156, 0);
__storeI32($l8 + 11152, $l19);
$t162 = F299::run(($l8 + 11152) & 0xFFFFFFFF, 1248048);
$t163 = (($t162 & 1) === 0);
if ($t163) { break 2; }
do {
do {
$t164 = $l2;
if ($t164) { break 1; }
$t165 = $l12;
if ($t165) { break 2; }
if (($addr = $l8 + 49456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t167 = (((int)(($t166 === 0))) === 0);
if ($t167) { break 22; }
break 23;
} while (false);
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$t168 = $l12;
if ($t168) { continue 25; }
F45::run(1352471565, 409);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = ($l12 + 4294967295) & 0xFFFFFFFF;
continue 24;
} while (false);
do {
if (($addr = $l19) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t170 = ($t169 === 29300);
if ($t170) { break 1; }
$l10 = 1;
break 4;
} while (false);
$l9 = 0;
break 4;
} while (false);
$t171 = $l12;
if ($t171) { continue 22; }
__storeI64($l8 + 10744, -5764607523034234880);
__storeI64($l8 + 10736, 5);
__storeI32($l8 + 10732, 0);
__storeI32($l8 + 10728, $l19);
do {
$t172 = F299::run(($l8 + 10728) & 0xFFFFFFFF, 1247952);
$t173 = $t172 & 1;
if ($t173) { break 1; }
__storeI64($l8 + 10992, -5764607523034234880);
__storeI64($l8 + 10984, 5);
__storeI32($l8 + 10980, 0);
__storeI32($l8 + 10976, $l19);
$t174 = F299::run(($l8 + 10976) & 0xFFFFFFFF, 1247880);
$t175 = $t174 & 1;
if ($t175) { break 1; }
__storeI64($l8 + 11480, -5764607523034234880);
__storeI64($l8 + 11472, 5);
$l10 = 0;
__storeI32($l8 + 11468, 0);
__storeI32($l8 + 11464, $l19);
$t176 = F299::run(($l8 + 11464) & 0xFFFFFFFF, 1248072);
$t177 = (($t176 & 1) === 0);
if ($t177) { break 3; }
} while (false);
$l19 = $l2 & $l17;
$l12 = 0;
$l17 = 1;
$t178 = $l19;
if ($t178) { continue 22; }
if (($addr = $l8 + 49456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t180 = (((int)(($t179 === 0))) === 0);
if ($t180) { break 18; }
break 19;
} while (false);
F52::run(1352471565, 378);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l8 + 49432, -5764607523034234880);
__storeI64($l8 + 49424, $l27);
$l9 = 0;
__storeI32($l8 + 49420, 0);
__storeI32($l8 + 49416, $l19);
$t181 = F299::run(($l8 + 49416) & 0xFFFFFFFF, 1248264);
$t182 = (($t181 & 1) === 0);
if ($t182) { break 2; }
} while (false);
$l17 = $l2;
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t183 = ($l10 === 0);
if ($t183) { break 1; }
if (($addr = $l19) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t185 = ($t184 === 25716);
if ($t185) { break 2; }
} while (false);
__storeI64($l8 + 49408, -5764607523034234880);
__storeI64($l8 + 49400, $l27);
__storeI32($l8 + 49396, 0);
__storeI32($l8 + 49392, $l19);
$t186 = F299::run(($l8 + 49392) & 0xFFFFFFFF, 1248504);
$t187 = $t186 & 1;
if ($t187) { break 1; }
__storeI64($l8 + 49384, -5764607523034234880);
__storeI64($l8 + 49376, $l27);
__storeI32($l8 + 49372, 0);
__storeI32($l8 + 49368, $l19);
$t188 = F299::run(($l8 + 49368) & 0xFFFFFFFF, 1247976);
$t189 = (($t188 & 1) === 0);
if ($t189) { break 2; }
} while (false);
do {
$t190 = $l2;
if ($t190) { break 1; }
$l9 = 0;
$l2 = 0;
break 8;
} while (false);
$t191 = (($l20 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t191) { break 2; }
$t192 = (($l21 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t192) { break 2; }
do {
$t193 = $l3;
if ($t193) { break 1; }
$t194 = __loadI328S((($l18 + $l13) & 0xFFFFFFFF));
$t195 = (($t194 >= 0x80000000 ? $t194 - 0x100000000 : $t194) <= __s32(4294967231));
if ($t195) { break 4; }
} while (false);
do {
$t196 = ($l20 === $l21);
if ($t196) { break 1; }
$t197 = __loadI328S((($l18 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t198 = (($t197 >= 0x80000000 ? $t197 - 0x100000000 : $t197) <= __s32(4294967231));
if ($t198) { break 5; }
} while (false);
do {
$l40 = (\is_int($v64 = $l20 - $l40) ? $v64 : __sub64($l20, $l40));
$t199 = ((7 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t199) { break 1; }
$l17 = 1;
$l27 = 1;
$t200 = (($l15 & 1) === 0);
if ($t200) { break 15; }
break 7;
} while (false);
__storeI64($l8 + 49360, -5764607523034234880);
$l2 = 0;
__storeI32($l8 + 49348, 0);
__storeI32($l8 + 49344, ($l18 + $l13) & 0xFFFFFFFF);
__storeI64($l8 + 49352, $l40);
F1075::run(($l8 + 120) & 0xFFFFFFFF, ($l8 + 49344) & 0xFFFFFFFF, 1248552);
do {
if (($addr = $l8 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = (($t202 === 0)) ? $t201 : $l40;
$t203 = (($l39 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t203) { break 1; }
$l9 = 1;
$l17 = 1;
break 8;
} while (false);
$l41 = (\is_int($v64 = $l20 + $l41) ? $v64 : __add64($l20, $l41));
$l27 = (\is_int($v64 = $l39 + 7) ? $v64 : __add64($l39, 7));
$l42 = ((($l27 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN))) ? $l41 : $l27;
$l19 = ($l34 + (((($l39 & 0xFFFFFFFF)) + $l13) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t204 = (($l27 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t204) { break 1; }
$l27 = $l42;
break 7;
} while (false);
do {
do {
if (($addr = $l19) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t205 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t205;
$t206 = ($l3 + 4294967264) & 0xFFFFFFFF;
if ($t206 === 0) { break 2; } elseif ($t206 === 1) { break 8; } elseif ($t206 === 2) { break 2; } else { break 1; }
} while (false);
$t207 = ($l3 === 61);
if ($t207) { break 1; }
$t208 = ($l3 !== 39);
if ($t208) { break 7; }
} while (false);
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1));
continue 1;
}
} while (false);
$l12 = 0;
$t209 = (($l15 & $l2) === 0);
if ($t209) { continue 23; }
__storeI64($l8 + 49336, -5764607523034234880);
__storeI64($l8 + 49328, $l27);
$l12 = 0;
__storeI32($l8 + 49324, 0);
__storeI32($l8 + 49320, $l19);
$l15 = 1;
$t210 = F299::run(($l8 + 49320) & 0xFFFFFFFF, 1217368);
$t211 = (($t210 & 1) === 0);
if ($t211) { continue 23; }
F99::run(($l8 + 49440) & 0xFFFFFFFF, 32);
continue 23;
} while (false);
F48::run(1352471565, 533);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1352471565, 533);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1352471565, 533);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l40 = 0;
$l39 = (\is_int($v64 = $l41 - $l27) ? $v64 : __sub64($l41, $l27));
$l39 = ((($l41 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? 0 : $l39;
$l19 = ($l18 + (($l13 + (($l27 & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t212 = ($l39 === 0);
if ($t212) { break 2; }
if (($addr = $l19) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t213 = \ord($__bloodpdfEngineM[$addr]);
$l3 = ($t213 + 4294967248) & 0xFFFFFFFF;
$t214 = (($l3 & 255) > 9);
if ($t214) { break 2; }
$l40 = ((($l40 ^ \PHP_INT_MIN) < (1001 ^ \PHP_INT_MIN))) ? (__add64(((\is_int($v64 = $l40 * 10) ? $v64 : __mul64($l40, 10))), ($l3 & 255))) : $l40;
$l39 = (\is_int($v64 = $l39 + -1) ? $v64 : __add64($l39, -1));
$l19 = ($l19 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l27 = (__ltu64(((\is_int($v64 = $l40 + -1) ? $v64 : __add64($l40, -1))), 64)) ? $l40 : 1;
$l17 = 1;
$t215 = (($l15 & 1) === 0);
if ($t215) { break 9; }
} while (false);
$l2 = 0;
$l9 = 1;
break 2;
} while (false);
$t216 = (($l15 & 1) === 0);
if ($t216) { break 2; }
$l27 = 1;
} while (false);
do {
do {
do {
do {
$t217 = ($l37 !== 1);
if ($t217) { break 1; }
$t218 = !(($l38 ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN));
if ($t218) { break 2; }
if (($addr = $l8 + 49448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t220 = ($t219 === 0);
if ($t220) { break 3; }
F264::run(($l8 + 96) & 0xFFFFFFFF, ($l8 + 49440) & 0xFFFFFFFF);
__storeI32($l8 + 7012, 0);
if (($addr = $l8 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 7024, $t221);
if (($addr = $l8 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 7016, $t222);
if (($addr = $l8 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 7008, $t223);
F520::run(($l8 + 7928) & 0xFFFFFFFF, $l38, ($l8 + 7008) & 0xFFFFFFFF);
if (($addr = $l8 + 7024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t225 = ($t224 < 1);
if ($t225) { break 4; }
F64::run(($l8 + 7008) & 0xFFFFFFFF);
break 4;
} while (false);
if (($addr = $l8 + 49456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t227 = ($t226 === 0);
if ($t227) { break 3; }
$t228 = __loadI6432U($l8 + 49440);
F85::run($t228);
break 3;
} while (false);
if (($addr = $l8 + 49456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t230 = ($t229 === 0);
if ($t230) { break 2; }
$t231 = __loadI6432U($l8 + 49440);
F85::run($t231);
break 2;
} while (false);
if (($addr = $l8 + 49456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t233 = ($t232 === 0);
if ($t233) { break 1; }
$t234 = __loadI6432U($l8 + 49440);
F85::run($t234);
} while (false);
__storeI64($l8 + 49456, 0);
__storeI64($l8 + 49448, 0);
__storeI64($l8 + 49440, 0);
$l40 = (\is_int($v64 = $l38 + $l37) ? $v64 : __add64($l38, $l37));
$t235 = (($l40 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t235) { break 3; }
$l37 = 1;
$l38 = $l40;
$t236 = $l2;
if ($t236) { break 2; }
break 4;
} while (false);
$l27 = 1;
$t237 = ($l2 === 0);
if ($t237) { break 3; }
} while (false);
$l15 = 0;
$l38 = 0;
break 3;
} while (false);
F45::run(1352471565, 705);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = 0;
} while (false);
$l12 = 0;
$t238 = ($l9 === 0);
if ($t238) { continue 11; }
} while (false);
$l12 = 0;
$l15 = 1;
$l37 = $l27;
continue 10;
} while (false);
$l3 = $l9;
} while (false);
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1));
continue 1;
}
} while (false);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
continue 1;
}
} while (false);
$t239 = __loadI6432U($l8 + 49440);
F85::run($t239);
} while (false);
if (($addr = $l8 + 7944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 43648, $t240);
if (($addr = $l8 + 7936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 43640, $t241);
if (($addr = $l8 + 7928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 43632, $t242);
__copy($__bloodpdfEngineM, ($l8 + 7928) & 0xFFFFFFFF, ($l8 + 47968) & 0xFFFFFFFF, 280);
__fill($__bloodpdfEngineM, ($l8 + 7008) & 0xFFFFFFFF, 0, 128);
F393::run(($l8 + 11152) & 0xFFFFFFFF, ($l8 + 48248) & 0xFFFFFFFF, $l22);
$t243 = F247::run(($l8 + 48248) & 0xFFFFFFFF, $l22);
$l43 = $t243;
F248::run(($l8 + 80) & 0xFFFFFFFF, ($l8 + 48248) & 0xFFFFFFFF, $l22, 0, 1244976);
__storeI328($l8 + 10728, 1);
if (($addr = $l8 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 10744, $t244);
if (($addr = $l8 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 10736, $t245);
if (($addr = $l0 + 6952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F394::run(($l8 + 14920) & 0xFFFFFFFF, ($l8 + 7928) & 0xFFFFFFFF, ($l8 + 43656) & 0xFFFFFFFF, $l6, $l7, $l25, $l26, $l24, $l23, ($l8 + 10728) & 0xFFFFFFFF, ($l8 + 11152) & 0xFFFFFFFF, 1, $t246, 0, $l43, ($l8 + 7008) & 0xFFFFFFFF, 0, $l33, ($l8 + 43632) & 0xFFFFFFFF);
break 6;
} while (false);
$l12 = 0;
$l17 = 1;
$l38 = 0;
$l20 = $l27;
continue 1;
}
break;
}
} while (false);
$l11 = ($l0 + 4904) & 0xFFFFFFFF;
F2241::run(($l8 + 24568) & 0xFFFFFFFF, $l11);
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t247 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t247;
__storeI328($l0, 0);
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
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t248 = ($l19 === 0);
if ($t248) { break 1; }
__copy($__bloodpdfEngineM, ($l8 + 21728) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF, 2840);
if (($addr = $l8 + 24528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 24832, __fdiv($t249, (0.75)));
do {
if (($addr = $l0 + 7536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t251 = ($t250 === 0);
if ($t251) { break 1; }
F2283::run(($l8 + 21728) & 0xFFFFFFFF, $l11, $l1, $l4);
if (($addr = $l0 + 7536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t252;
$t253 = ($l20 === 0);
if ($t253) { break 3; }
if (($addr = $l0 + 7528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t254 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t254;
do {
if (($addr = $l0 + 7544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t256 = ($t255 !== 0);
if ($t256) { break 1; }
__storeI64($l8 + 7024, 0);
__storeI64($l8 + 7016, $l20);
__storeI32($l8 + 7012, 0);
__storeI32($l8 + 7008, $l12);
F2266::run(($l8 + 7008) & 0xFFFFFFFF, $l20, $l20, 551279577);
if (($addr = $l8 + 7008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t257;
if (($addr = $l8 + 7016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t258;
if (($addr = $l8 + 7024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7544, $t259);
__storeI64($l0 + 7536, $l20);
__storeI32($l0 + 7532, 0);
__storeI32($l0 + 7528, $l12);
} while (false);
if (($addr = $l8 + 24720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t260;
F1639::run(($l8 + 7928) & 0xFFFFFFFF, ($l8 + 21728) & 0xFFFFFFFF, ($l8 + 24568) & 0xFFFFFFFF, $l1, $l3);
$t261 = F1640::run(($l8 + 21728) & 0xFFFFFFFF, ($l8 + 24568) & 0xFFFFFFFF, $l1);
$l10 = $t261;
__storeI64($l8 + 7024, 0);
__storeI64($l8 + 7016, 0);
__storeI64($l8 + 7008, 0);
do {
$t262 = !(($l1 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t262) { break 1; }
do {
if (($addr = $l8 + 24512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t264 = ($t263 === 0);
if ($t264) { break 1; }
__storeI64($l8 + 24512, 0);
} while (false);
$l18 = ($l8 + 24504) & 0xFFFFFFFF;
$l3 = 4;
if (($addr = $l8 + 24712) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t265;
$l19 = $l1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t266 = __loadI32((((($l9 + ((($l19 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF));
$l19 = $t266;
$t267 = ($l19 === 4294967295);
if ($t267) { break 2; }
$t268 = F74::run($l18, 4, 935690579);
__storeI32($t268, $l19);
$l3 = 8;
$t269 = (($l19 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t269) { continue 1; }
break;
}
F48::run(467845289, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l8 + 24512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t270;
if (($addr = $l8 + 24504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ((((((($l20 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $t271) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t272 = ($l20 === 0);
if ($t272) { break 2; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t273;
$t274 = F74::run(($l8 + 7008) & 0xFFFFFFFF, 16, 935690579);
$l19 = $t274;
__storeI32($l19 + 12, $l10);
__storeI32($l19 + 8, 4);
__storeI32($l19 + 4, $l1);
__storeI32($l19, $l9);
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1));
continue 1;
}
} while (false);
F1641::run(($l8 + 21728) & 0xFFFFFFFF, ($l8 + 24568) & 0xFFFFFFFF, ($l8 + 7928) & 0xFFFFFFFF, ($l12 + 1304) & 0xFFFFFFFF, ($l8 + 7008) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 7024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t276 = ($t275 === 0);
if ($t276) { break 1; }
$t277 = __loadI6432U($l8 + 7008);
F85::run($t277);
} while (false);
F1642::run(($l8 + 7928) & 0xFFFFFFFF);
__storeI32($l8 + 24560, 4294967295);
if (($addr = $l0 + 7536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t279 = ($t278 === 0);
if ($t279) { break 4; }
if (($addr = $l0 + 7528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 24024) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 24032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2269::run($t280, ($l0 + 7448) & 0xFFFFFFFF, ($l8 + 24568) & 0xFFFFFFFF, $l2, $t281, $t282);
if (($addr = $l0 + 7536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t283;
$t284 = ($l20 === 0);
if ($t284) { break 5; }
$l19 = ($l8 + 24024) & 0xFFFFFFFF;
if (($addr = $l0 + 7528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t285;
do {
if (($addr = $l0 + 7544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t287 = ($t286 !== 0);
if ($t287) { break 1; }
__storeI64($l8 + 7024, 0);
__storeI64($l8 + 7016, $l20);
__storeI32($l8 + 7012, 0);
__storeI32($l8 + 7008, $l3);
F2266::run(($l8 + 7008) & 0xFFFFFFFF, $l20, $l20, 551279577);
if (($addr = $l8 + 7008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t288;
if (($addr = $l8 + 7016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t289;
if (($addr = $l8 + 7024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7544, $t290);
__storeI64($l0 + 7536, $l20);
__storeI32($l0 + 7532, 0);
__storeI32($l0 + 7528, $l3);
} while (false);
F2270::run($l3, ($l8 + 21728) & 0xFFFFFFFF);
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t291;
__storeI64($l19, 0);
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t292;
__storeI64($l19 + 8, 0);
if (($addr = $l19 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t293;
__storeI64($l19 + 16, 0);
__storeI64($l8 + 21720, $l27);
__storeI64($l8 + 21712, $l21);
__storeI64($l8 + 21704, $l20);
$l3 = ($l8 + 22944) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 21576) & 0xFFFFFFFF, $l3, 128);
__fill($__bloodpdfEngineM, $l3, 0, 128);
$l9 = ($l8 + 23072) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 21448) & 0xFFFFFFFF, $l9, 128);
__fill($__bloodpdfEngineM, $l9, 0, 128);
do {
do {
if (($addr = $l0 + 7674) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t294 = \ord($__bloodpdfEngineM[$addr]);
$t295 = $t294;
if ($t295) { break 1; }
if (($addr = $l0 + 7600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t296;
__storeI64($l0 + 7600, 0);
if (($addr = $l0 + 7608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t297;
__storeI64($l0 + 7608, 0);
if (($addr = $l0 + 7616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t298 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t298;
__storeI64($l0 + 7616, 0);
__storeI64($l8 + 21400, 0);
__storeI64($l8 + 21408, 0);
__storeI64($l8 + 21416, 0);
__storeI64($l8 + 21440, $l27);
__storeI64($l8 + 21432, $l21);
__storeI64($l8 + 21424, $l20);
if (($addr = $l0 + 7536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t299;
$t300 = ($l20 === 0);
if ($t300) { break 2; }
__copy($__bloodpdfEngineM, ($l8 + 7928) & 0xFFFFFFFF, ($l8 + 24568) & 0xFFFFFFFF, 280);
if (($addr = $l0 + 7528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t301;
do {
if (($addr = $l0 + 7544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t303 = ($t302 !== 0);
if ($t303) { break 1; }
__storeI64($l8 + 7024, 0);
__storeI64($l8 + 7016, $l20);
__storeI32($l8 + 7012, 0);
__storeI32($l8 + 7008, $l18);
F2266::run(($l8 + 7008) & 0xFFFFFFFF, $l20, $l20, 551279577);
if (($addr = $l8 + 7008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t304;
if (($addr = $l8 + 7016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t305;
if (($addr = $l8 + 7024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7544, $t306);
__storeI64($l0 + 7536, $l20);
__storeI32($l0 + 7532, 0);
__storeI32($l0 + 7528, $l18);
} while (false);
$l10 = ($l0 + 7600) & 0xFFFFFFFF;
F2272::run(($l8 + 7008) & 0xFFFFFFFF, $l18, ($l8 + 7928) & 0xFFFFFFFF, ($l8 + 21704) & 0xFFFFFFFF, ($l8 + 21576) & 0xFFFFFFFF, ($l8 + 21448) & 0xFFFFFFFF, $l1, ($l8 + 21424) & 0xFFFFFFFF, ($l8 + 21400) & 0xFFFFFFFF, 0);
do {
if (($addr = $l0 + 7616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t308 = ($t307 === 0);
if ($t308) { break 1; }
$t309 = __loadI6432U($l10);
F85::run($t309);
} while (false);
if (($addr = $l8 + 7024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t310);
if (($addr = $l8 + 7016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t311);
if (($addr = $l8 + 7008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t312 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t312);
if (($addr = $l0 + 7536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t313 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t313;
$t314 = ($l20 === 0);
if ($t314) { break 8; }
if (($addr = $l0 + 7528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t315;
do {
if (($addr = $l0 + 7544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t316 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t317 = ($t316 !== 0);
if ($t317) { break 1; }
__storeI64($l8 + 7024, 0);
__storeI64($l8 + 7016, $l20);
__storeI32($l8 + 7012, 0);
__storeI32($l8 + 7008, $l10);
F2266::run(($l8 + 7008) & 0xFFFFFFFF, $l20, $l20, 551279577);
if (($addr = $l8 + 7008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t318 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t318;
if (($addr = $l8 + 7016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t319 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t319;
if (($addr = $l8 + 7024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t320 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7544, $t320);
__storeI64($l0 + 7536, $l20);
__storeI32($l0 + 7532, 0);
__storeI32($l0 + 7528, $l10);
} while (false);
F2273::run($l10, $l2);
if (($addr = $l0 + 7536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t321 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t321;
$t322 = ($l20 === 0);
if ($t322) { break 9; }
if (($addr = $l0 + 7528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t323;
do {
if (($addr = $l0 + 7544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t325 = ($t324 !== 0);
if ($t325) { break 1; }
__storeI64($l8 + 7024, 0);
__storeI64($l8 + 7016, $l20);
__storeI32($l8 + 7012, 0);
__storeI32($l8 + 7008, $l10);
F2266::run(($l8 + 7008) & 0xFFFFFFFF, $l20, $l20, 551279577);
if (($addr = $l8 + 7008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t326 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t326;
if (($addr = $l8 + 7016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t327 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t327;
if (($addr = $l8 + 7024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7544, $t328);
__storeI64($l0 + 7536, $l20);
__storeI32($l0 + 7532, 0);
__storeI32($l0 + 7528, $l10);
} while (false);
F633::run($l10, $l7);
if (($addr = $l0 + 7536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t329 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t329;
$t330 = ($l20 === 0);
if ($t330) { break 10; }
if (($addr = $l0 + 7528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t331 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t331;
do {
if (($addr = $l0 + 7544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t332 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t333 = ($t332 !== 0);
if ($t333) { break 1; }
__storeI64($l8 + 7024, 0);
__storeI64($l8 + 7016, $l20);
__storeI32($l8 + 7012, 0);
__storeI32($l8 + 7008, $l10);
F2266::run(($l8 + 7008) & 0xFFFFFFFF, $l20, $l20, 551279577);
if (($addr = $l8 + 7008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t334 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t334;
if (($addr = $l8 + 7016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t335 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t335;
if (($addr = $l8 + 7024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7544, $t336);
__storeI64($l0 + 7536, $l20);
__storeI32($l0 + 7532, 0);
__storeI32($l0 + 7528, $l10);
} while (false);
F2277::run($l10, $l6, ($l0 + 7552) & 0xFFFFFFFF);
if (($addr = $l0 + 7536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t337 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t337;
$t338 = ($l20 === 0);
if ($t338) { break 11; }
if (($addr = $l0 + 7528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t339 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t339;
if (($addr = $l0 + 7544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t341 = ($t340 !== 0);
if ($t341) { break 18; }
__storeI64($l8 + 7024, 0);
__storeI64($l8 + 7016, $l20);
__storeI32($l8 + 7012, 0);
__storeI32($l8 + 7008, $l10);
F2266::run(($l8 + 7008) & 0xFFFFFFFF, $l20, $l20, 551279577);
break 17;
} while (false);
if (($addr = $l0 + 7536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t342 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t342;
$t343 = ($l20 === 0);
if ($t343) { break 11; }
__copy($__bloodpdfEngineM, ($l8 + 7928) & 0xFFFFFFFF, ($l8 + 24568) & 0xFFFFFFFF, 280);
if (($addr = $l0 + 7528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t344 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t344;
do {
if (($addr = $l0 + 7544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t345 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t346 = ($t345 !== 0);
if ($t346) { break 1; }
__storeI64($l8 + 7024, 0);
__storeI64($l8 + 7016, $l20);
__storeI32($l8 + 7012, 0);
__storeI32($l8 + 7008, $l10);
F2266::run(($l8 + 7008) & 0xFFFFFFFF, $l20, $l20, 551279577);
if (($addr = $l8 + 7008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t347 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t347;
if (($addr = $l8 + 7016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t348 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t348;
if (($addr = $l8 + 7024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t349 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7544, $t349);
__storeI64($l0 + 7536, $l20);
__storeI32($l0 + 7532, 0);
__storeI32($l0 + 7528, $l10);
} while (false);
F2274::run($l10, ($l8 + 7928) & 0xFFFFFFFF, ($l8 + 21704) & 0xFFFFFFFF, ($l8 + 21576) & 0xFFFFFFFF, ($l8 + 21448) & 0xFFFFFFFF);
if (($addr = $l0 + 7536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t350 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t350;
$t351 = ($l20 === 0);
if ($t351) { break 12; }
if (($addr = $l0 + 7528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t352;
do {
if (($addr = $l0 + 7544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t353 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t354 = ($t353 !== 0);
if ($t354) { break 1; }
__storeI64($l8 + 7024, 0);
__storeI64($l8 + 7016, $l20);
__storeI32($l8 + 7012, 0);
__storeI32($l8 + 7008, $l10);
F2266::run(($l8 + 7008) & 0xFFFFFFFF, $l20, $l20, 551279577);
if (($addr = $l8 + 7008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t355;
if (($addr = $l8 + 7016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t356 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t356;
if (($addr = $l8 + 7024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t357 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7544, $t357);
__storeI64($l0 + 7536, $l20);
__storeI32($l0 + 7532, 0);
__storeI32($l0 + 7528, $l10);
} while (false);
F2273::run($l10, $l2);
if (($addr = $l0 + 7536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t358;
$t359 = ($l20 === 0);
if ($t359) { break 13; }
if (($addr = $l0 + 7528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t360 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t360;
do {
if (($addr = $l0 + 7544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t362 = ($t361 !== 0);
if ($t362) { break 1; }
__storeI64($l8 + 7024, 0);
__storeI64($l8 + 7016, $l20);
__storeI32($l8 + 7012, 0);
__storeI32($l8 + 7008, $l10);
F2266::run(($l8 + 7008) & 0xFFFFFFFF, $l20, $l20, 551279577);
if (($addr = $l8 + 7008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t363;
if (($addr = $l8 + 7016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t364 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t364;
if (($addr = $l8 + 7024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7544, $t365);
__storeI64($l0 + 7536, $l20);
__storeI32($l0 + 7532, 0);
__storeI32($l0 + 7528, $l10);
} while (false);
F633::run($l10, $l7);
if (($addr = $l0 + 7536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t366;
$t367 = ($l20 === 0);
if ($t367) { break 14; }
if (($addr = $l0 + 7528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t368;
if (($addr = $l0 + 7656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t369 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t369;
if (($addr = $l0 + 7648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t370 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t370;
do {
if (($addr = $l0 + 7544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t372 = ($t371 !== 0);
if ($t372) { break 1; }
__storeI64($l8 + 7024, 0);
__storeI64($l8 + 7016, $l20);
__storeI32($l8 + 7012, 0);
__storeI32($l8 + 7008, $l10);
F2266::run(($l8 + 7008) & 0xFFFFFFFF, $l20, $l20, 551279577);
if (($addr = $l8 + 7008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t373;
if (($addr = $l8 + 7016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t374 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t374;
if (($addr = $l8 + 7024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t375 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7544, $t375);
__storeI64($l0 + 7536, $l20);
__storeI32($l0 + 7532, 0);
__storeI32($l0 + 7528, $l10);
} while (false);
F1647::run($l10, $l1, $l2, $l24, $l23, $l6, ($l0 + 7552) & 0xFFFFFFFF);
if (($addr = $l0 + 7536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t376 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t376;
$t377 = ($l20 === 0);
if ($t377) { break 15; }
if (($addr = $l0 + 7528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t378 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t378;
if (($addr = $l0 + 7544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t380 = ($t379 !== 0);
if ($t380) { break 17; }
__storeI64($l8 + 7024, 0);
__storeI64($l8 + 7016, $l20);
__storeI32($l8 + 7012, 0);
__storeI32($l8 + 7008, $l10);
F2266::run(($l8 + 7008) & 0xFFFFFFFF, $l20, $l20, 551279577);
break 16;
} while (false);
F48::run(275639788, 689);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F337::run(($l8 + 24568) & 0xFFFFFFFF);
break 16;
} while (false);
F337::run(($l8 + 24568) & 0xFFFFFFFF);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t381 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7520, $t381);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7512, $t382);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t383 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7504, $t383);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t384 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7496, $t384);
break 21;
} while (false);
F48::run(275639788, 589);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(275639788, 603);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(275639788, 613);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(275639788, 702);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(275639788, 708);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(275639788, 714);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(275639788, 722);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(275639788, 638);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(275639788, 647);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(275639788, 653);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(275639788, 659);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(275639788, 673);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l8 + 7016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t385 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t385;
if (($addr = $l8 + 7008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t386 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t386;
if (($addr = $l8 + 7024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t387 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7544, $t387);
__storeI64($l0 + 7536, $l20);
__storeI32($l0 + 7532, 0);
__storeI32($l0 + 7528, $l10);
} while (false);
F633::run($l10, $l7);
if (($addr = $l0 + 7536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t388 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t388;
$t389 = ($l20 === 0);
if ($t389) { break 2; }
if (($addr = $l0 + 7528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t390 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t390;
do {
if (($addr = $l0 + 7544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t391 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t392 = ($t391 !== 0);
if ($t392) { break 1; }
__storeI64($l8 + 7024, 0);
__storeI64($l8 + 7016, $l20);
__storeI32($l8 + 7012, 0);
__storeI32($l8 + 7008, $l10);
F2266::run(($l8 + 7008) & 0xFFFFFFFF, $l20, $l20, 551279577);
if (($addr = $l8 + 7008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t393 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t393;
if (($addr = $l8 + 7016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t394 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t394;
if (($addr = $l8 + 7024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t395 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7544, $t395);
__storeI64($l0 + 7536, $l20);
__storeI32($l0 + 7532, 0);
__storeI32($l0 + 7528, $l10);
} while (false);
F2276::run($l10, ($l0 + 7576) & 0xFFFFFFFF);
if (($addr = $l0 + 7536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t396 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t396;
$t397 = ($l20 === 0);
if ($t397) { break 3; }
if (($addr = $l0 + 7528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t398 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t398;
do {
if (($addr = $l0 + 7544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t399 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t400 = ($t399 !== 0);
if ($t400) { break 1; }
__storeI64($l8 + 7024, 0);
__storeI64($l8 + 7016, $l20);
__storeI32($l8 + 7012, 0);
__storeI32($l8 + 7008, $l10);
F2266::run(($l8 + 7008) & 0xFFFFFFFF, $l20, $l20, 551279577);
if (($addr = $l8 + 7008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t401 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t401;
if (($addr = $l8 + 7016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t402 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t402;
if (($addr = $l8 + 7024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t403 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7544, $t403);
__storeI64($l0 + 7536, $l20);
__storeI32($l0 + 7532, 0);
__storeI32($l0 + 7528, $l10);
} while (false);
F2288::run(($l8 + 20272) & 0xFFFFFFFF, $l10);
__copy($__bloodpdfEngineM, ($l8 + 3024) & 0xFFFFFFFF, ($l8 + 20272) & 0xFFFFFFFF, 568);
F2289::run(($l8 + 3024) & 0xFFFFFFFF, ($l8 + 20272) & 0xFFFFFFFF);
if (($addr = $l8 + 3024) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t404 = \ord($__bloodpdfEngineM[$addr]);
$t405 = ($t404 === 0);
if ($t405) { break 1; }
$l10 = ($l8 + 20280) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 21120) & 0xFFFFFFFF, $l10, 280);
__fill($__bloodpdfEngineM, $l10, 0, 280);
if (($addr = $l8 + 20576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t406 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 21112, $t406);
if (($addr = $l8 + 20568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t407 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 21104, $t407);
if (($addr = $l8 + 20560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t408 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 21096, $t408);
__storeI64($l8 + 20560, 0);
__storeI64($l8 + 20568, 0);
__storeI64($l8 + 20576, 0);
$l10 = ($l8 + 20584) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 20968) & 0xFFFFFFFF, $l10, 128);
__fill($__bloodpdfEngineM, $l10, 0, 128);
$l10 = ($l8 + 20712) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 20840) & 0xFFFFFFFF, $l10, 128);
__fill($__bloodpdfEngineM, $l10, 0, 128);
F2290::run($l11, ($l8 + 21120) & 0xFFFFFFFF, $l5);
do {
if (($addr = $l8 + 24040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t409 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t410 = ($t409 === 0);
if ($t410) { break 1; }
$t411 = __loadI6432U($l8 + 24024);
F85::run($t411);
} while (false);
if (($addr = $l8 + 21112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t412 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 16, $t412);
if (($addr = $l8 + 21104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t413 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 8, $t413);
if (($addr = $l8 + 21096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t414 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19, $t414);
F622::run($l3);
__copy($__bloodpdfEngineM, $l3, ($l8 + 20968) & 0xFFFFFFFF, 128);
F622::run($l9);
__copy($__bloodpdfEngineM, $l9, ($l8 + 20840) & 0xFFFFFFFF, 128);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t415 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t415;
F2291::run(($l8 + 21728) & 0xFFFFFFFF, $l20);
if (($addr = $l0 + 7536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t416 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t416;
$t417 = ($l21 === 0);
if ($t417) { break 4; }
if (($addr = $l0 + 7528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t418 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t418;
do {
if (($addr = $l0 + 7544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t419 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t420 = ($t419 !== 0);
if ($t420) { break 1; }
__storeI64($l8 + 7024, 0);
__storeI64($l8 + 7016, $l21);
__storeI32($l8 + 7012, 0);
__storeI32($l8 + 7008, $l19);
F2266::run(($l8 + 7008) & 0xFFFFFFFF, $l21, $l21, 551279577);
if (($addr = $l8 + 7008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t421 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t421;
if (($addr = $l8 + 7016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t422 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t422;
if (($addr = $l8 + 7024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t423 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7544, $t423);
__storeI64($l0 + 7536, $l21);
__storeI32($l0 + 7532, 0);
__storeI32($l0 + 7528, $l19);
} while (false);
F2292::run($l19, $l20);
} while (false);
$l19 = ($l0 + 1) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 184) & 0xFFFFFFFF, ($l8 + 21728) & 0xFFFFFFFF, 2840);
do {
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t424 = \ord($__bloodpdfEngineM[$addr]);
$t425 = ($t424 !== 1);
if ($t425) { break 1; }
F2293::run($l0);
} while (false);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l19, ($l8 + 177) & 0xFFFFFFFF, 2847);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t426 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7496, $t426);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t427 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7504, $t427);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t428 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7512, $t428);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t429 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7520, $t429);
if (($addr = $l8 + 20272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t430 = \ord($__bloodpdfEngineM[$addr]);
$t431 = ($t430 !== 1);
if ($t431) { break 6; }
F2294::run(($l8 + 20272) & 0xFFFFFFFF);
break 6;
} while (false);
F48::run(275639788, 728);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(275639788, 737);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(275639788, 767);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l8 + 43648, 0);
__storeI64($l8 + 43640, 0);
__storeI64($l8 + 43632, 0);
F323::run(0, 0, 0);
__copy($__bloodpdfEngineM, ($l8 + 7928) & 0xFFFFFFFF, ($l8 + 47968) & 0xFFFFFFFF, 280);
__fill($__bloodpdfEngineM, ($l8 + 7008) & 0xFFFFFFFF, 0, 128);
F393::run(($l8 + 11152) & 0xFFFFFFFF, ($l8 + 48248) & 0xFFFFFFFF, $l22);
$t432 = F247::run(($l8 + 48248) & 0xFFFFFFFF, $l22);
$l43 = $t432;
F248::run(($l8 + 136) & 0xFFFFFFFF, ($l8 + 48248) & 0xFFFFFFFF, $l22, 0, 1244976);
__storeI328($l8 + 10728, 1);
__storeI64($l8 + 10976, 0);
__storeI64($l8 + 10984, 0);
__storeI64($l8 + 10992, 0);
if (($addr = $l8 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t433 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 10744, $t433);
if (($addr = $l8 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t434 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 10736, $t434);
if (($addr = $l0 + 6952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t435 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F394::run(($l8 + 14920) & 0xFFFFFFFF, ($l8 + 7928) & 0xFFFFFFFF, ($l8 + 43656) & 0xFFFFFFFF, $l6, $l7, $l25, $l26, $l24, $l23, ($l8 + 10728) & 0xFFFFFFFF, ($l8 + 11152) & 0xFFFFFFFF, 0, $t435, 0, $l43, ($l8 + 7008) & 0xFFFFFFFF, 1, $l33, ($l8 + 10976) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 38280) & 0xFFFFFFFF, ($l8 + 14920) & 0xFFFFFFFF, 5352);
$l19 = ($l8 + 42008) & 0xFFFFFFFF;
do {
if (($addr = $l8 + 42008) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t436 = \ord($__bloodpdfEngineM[$addr]);
$t437 = ($t436 !== 1);
if ($t437) { break 1; }
F399::run($l19);
} while (false);
__fill($__bloodpdfEngineM, $l19, 0, 640);
if (($addr = $l8 + 43560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t438 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t438;
__storeI64($l8 + 43560, 0);
if (($addr = $l8 + 43568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t439 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t439;
__storeI64($l8 + 43568, 0);
if (($addr = $l8 + 43576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t440 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t440;
__storeI64($l8 + 43576, 0);
__storeI64($l8 + 7944, $l27);
__storeI64($l8 + 7936, $l21);
__storeI64($l8 + 7928, $l20);
F335::run($l29, ($l8 + 7928) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 43520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t441 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 43476) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t442 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t442;
$t443 = !(($l19 ^ \PHP_INT_MIN) < ($t441 ^ \PHP_INT_MIN));
if ($t443) { break 1; }
if (($addr = $l8 + 43512) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t444 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t445 = __loadF64((((($t444 + ((($l19 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 552) & 0xFFFFFFFF));
$l23 = $t445;
if (($addr = $l0 + 6952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t446 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t447 = F356::run($t446);
$t448 = ($l23 == $t447);
if ($t448) { break 1; }
F248::run(($l8 + 64) & 0xFFFFFFFF, ($l8 + 48248) & 0xFFFFFFFF, $l22, 0, 1244976);
if (($addr = $l8 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t449 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t449;
if (($addr = $l8 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t450 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 7656, (\ceil((((__fdiv($t450, $l23)) * (1.3333333333333333)) + (-1.0E-6)))) * (0.75));
__storeF64($l0 + 7648, (\ceil((((__fdiv($l24, $l23)) * (1.3333333333333333)) + (-1.0E-6)))) * (0.75));
} while (false);
$l12 = ($l8 + 43512) & 0xFFFFFFFF;
$l13 = ($l8 + 43536) & 0xFFFFFFFF;
F374::run(($l8 + 48248) & 0xFFFFFFFF, $l13, $l7, $l29);
F357::run(($l8 + 14352) & 0xFFFFFFFF, ($l8 + 48248) & 0xFFFFFFFF, $l22);
F345::run(($l8 + 7928) & 0xFFFFFFFF, $l22, $l30, ($l8 + 14352) & 0xFFFFFFFF, $l6, $l7, $l29);
F358::run(($l8 + 14352) & 0xFFFFFFFF);
$l19 = ($l0 + 2848) & 0xFFFFFFFF;
F2248::run($l19);
__copy($__bloodpdfEngineM, $l19, ($l8 + 7928) & 0xFFFFFFFF, 2056);
if (($addr = $l8 + 38280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t451 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t451;
__copy($__bloodpdfEngineM, ($l8 + 11793) & 0xFFFFFFFF, (($l8 + 38280) & 0xFFFFFFFF) | 1, 2535);
if (($addr = $l8 + 40856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t452 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l44 = $t452;
if (($addr = $l8 + 40848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t453 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t453;
if (($addr = $l8 + 40844) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t454 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t454;
if (($addr = $l8 + 40840) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t455 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t455;
if (($addr = $l8 + 40832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t456 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t456;
if (($addr = $l8 + 40824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t457 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l47 = $t457;
if (($addr = $l8 + 40820) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t458 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = $t458;
if (($addr = $l8 + 40816) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t459 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t459;
__copy($__bloodpdfEngineM, ($l8 + 11569) & 0xFFFFFFFF, ($l8 + 40864) & 0xFFFFFFFF, 224);
__fill($__bloodpdfEngineM, ($l8 + 38280) & 0xFFFFFFFF, 0, 2808);
do {
do {
do {
do {
$t460 = ($l19 === 0);
if ($t460) { break 1; }
$l17 = ($l8 + 43384) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 35752) & 0xFFFFFFFF, ($l8 + 11800) & 0xFFFFFFFF, 2528);
__copy($__bloodpdfEngineM, ($l8 + 35528) & 0xFFFFFFFF, ($l8 + 11569) & 0xFFFFFFFF, 224);
__fill($__bloodpdfEngineM, ($l8 + 11793) & 0xFFFFFFFF, 0, 2535);
__fill($__bloodpdfEngineM, ($l8 + 11569) & 0xFFFFFFFF, 0, 224);
$t461 = $l4 & 1;
if ($t461) { break 2; }
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t462 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t462;
__storeI64($l13, 0);
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t463 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t463;
__storeI64($l13 + 8, 0);
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t464 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t464;
__storeI64($l13 + 16, 0);
__storeI64($l8 + 35520, $l27);
__storeI64($l8 + 35512, $l21);
__storeI64($l8 + 35504, $l20);
__copy($__bloodpdfEngineM, ($l8 + 11464) & 0xFFFFFFFF, $l17, 104);
__fill($__bloodpdfEngineM, $l17, 0, 104);
if (($addr = $l8 + 43488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t465 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t465;
__storeI64($l8 + 43488, 0);
if (($addr = $l8 + 43496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t466 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t466;
__storeI64($l8 + 43496, 0);
if (($addr = $l8 + 43504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t467 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t467;
__storeI64($l8 + 43504, 0);
__storeI64($l8 + 49432, $l27);
__storeI64($l8 + 49424, $l21);
__storeI64($l8 + 49416, $l20);
$l19 = ($l8 + 42648) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 11152) & 0xFFFFFFFF, $l19, 312);
__fill($__bloodpdfEngineM, $l19, 0, 312);
$l19 = ($l8 + 43208) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 10976) & 0xFFFFFFFF, $l19, 176);
__fill($__bloodpdfEngineM, $l19, 0, 176);
$l19 = ($l8 + 42960) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 10728) & 0xFFFFFFFF, $l19, 248);
__fill($__bloodpdfEngineM, $l19, 0, 248);
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t468 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t468;
__storeI64($l12, 0);
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t469 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t469;
__storeI64($l12 + 8, 0);
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t470 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t470;
__storeI64($l12 + 16, 0);
__storeI64($l8 + 49408, $l27);
__storeI64($l8 + 49400, $l21);
__storeI64($l8 + 49392, $l20);
__copy($__bloodpdfEngineM, ($l8 + 7928) & 0xFFFFFFFF, ($l8 + 35752) & 0xFFFFFFFF, 2528);
__storeI64($l8 + 10496, $l44);
__storeI64($l8 + 10488, $l45);
__storeI32($l8 + 10484, $l3);
__storeI32($l8 + 10480, $l16);
__storeI64($l8 + 10472, $l46);
__storeI64($l8 + 10464, $l47);
__storeI32($l8 + 10460, $l30);
__storeI32($l8 + 10456, $l35);
__copy($__bloodpdfEngineM, ($l8 + 10504) & 0xFFFFFFFF, ($l8 + 35528) & 0xFFFFFFFF, 224);
if (($addr = $l8 + 43584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t471 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t471;
__storeI64($l8 + 43584, 0);
if (($addr = $l8 + 43592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t472 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t472;
__storeI64($l8 + 43592, 0);
if (($addr = $l8 + 43600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t473 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t473;
__storeI64($l8 + 43600, 0);
__storeI64($l8 + 49384, $l27);
__storeI64($l8 + 49376, $l21);
__storeI64($l8 + 49368, $l20);
if (($addr = $l8 + 43608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t474 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t474;
__storeI64($l8 + 43608, 0);
if (($addr = $l8 + 43616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t475 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t475;
__storeI64($l8 + 43616, 0);
if (($addr = $l8 + 43624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t476 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t476;
__storeI64($l8 + 43624, 0);
__storeI64($l8 + 49360, $l27);
__storeI64($l8 + 49352, $l21);
__storeI64($l8 + 49344, $l20);
$l19 = ($l8 + 41088) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 7008) & 0xFFFFFFFF, $l19, 920);
__fill($__bloodpdfEngineM, $l19, 0, 920);
if (($addr = $l8 + 35504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t477 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 35512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t478 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F628::run(($l8 + 26008) & 0xFFFFFFFF, ($l8 + 11464) & 0xFFFFFFFF, ($l8 + 49416) & 0xFFFFFFFF, ($l8 + 11152) & 0xFFFFFFFF, ($l8 + 10976) & 0xFFFFFFFF, ($l8 + 10728) & 0xFFFFFFFF, ($l8 + 49392) & 0xFFFFFFFF, ($l8 + 7928) & 0xFFFFFFFF, ($l8 + 48248) & 0xFFFFFFFF, $l22, $l6, $t477, $t478, $l7, ($l8 + 49368) & 0xFFFFFFFF, ($l8 + 49344) & 0xFFFFFFFF, ($l8 + 7008) & 0xFFFFFFFF);
break 3;
} while (false);
if (($addr = $l8 + 43488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t479 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 43496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t480 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 43504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t481 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t479, $t480, $t481);
__storeI64($l8 + 43504, 0);
__storeI64($l8 + 43496, 0);
__storeI64($l8 + 43488, 0);
if (($addr = $l8 + 43512) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t482 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 43520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t483 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 43528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t484 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F331::run($t482, $t483, $t484);
__storeI64($l12 + 16, 0);
__storeI64($l12 + 8, 0);
__storeI64($l12, 0);
if (($addr = $l8 + 43536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t485 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 43544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t486 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 43552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t487 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F315::run($t485, $t486, $t487);
__storeI64($l13 + 16, 0);
__storeI64($l13 + 8, 0);
__storeI64($l13, 0);
if (($addr = $l8 + 43584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t488 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 43592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t489 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 43600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t490 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F325::run($t488, $t489, $t490);
__storeI64($l8 + 43600, 0);
__storeI64($l8 + 43592, 0);
__storeI64($l8 + 43584, 0);
if (($addr = $l8 + 43608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t491 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 43616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t492 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 43624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t493 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F326::run($t491, $t492, $t493);
__storeI64($l8 + 43624, 0);
__storeI64($l8 + 43616, 0);
__storeI64($l8 + 43608, 0);
$l19 = ((($l8 + 38280) & 0xFFFFFFFF) + 2808) & 0xFFFFFFFF;
do {
if (($addr = $l8 + 41088) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t494 = \ord($__bloodpdfEngineM[$addr]);
$t495 = ($t494 !== 1);
if ($t495) { break 1; }
F446::run($l19);
} while (false);
__fill($__bloodpdfEngineM, $l19, 0, 920);
F1785::run(($l8 + 45128) & 0xFFFFFFFF);
F359::run(($l8 + 48248) & 0xFFFFFFFF);
break 3;
} while (false);
$l20 = 0;
do {
do {
$t496 = ($l45 !== 0);
if ($t496) { break 1; }
__storeI64($l8 + 7944, 0);
__storeI64($l8 + 7936, 0);
__storeI64($l8 + 7928, 0);
break 2;
} while (false);
if (($addr = $l16 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t497 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t497;
do {
do {
$t498 = __loadI64((($l16 + 88) & 0xFFFFFFFF));
$l41 = $t498;
$t499 = (($l41 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t499) { break 1; }
if (($addr = $l16 + 576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t500 = \ord($__bloodpdfEngineM[$addr]);
$t501 = ($t500 !== 1);
if ($t501) { break 1; }
$l33 = 0;
if (($addr = $l16 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t502 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 42904) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t503 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 42912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t504 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F522::run(($l8 + 7008) & 0xFFFFFFFF, $t502, $l41, (\is_int($v64 = $l41 + -2) ? $v64 : __add64($l41, -2)), $l48, (($l47 === 0)) ? 1298688 : $l35, $l47, $t503, $t504, 0);
do {
do {
$t505 = ($l44 === 0);
if ($t505) { break 1; }
$l33 = $l3;
break 2;
} while (false);
__storeI64($l8 + 7944, 0);
__storeI64($l8 + 7936, $l45);
__storeI32($l8 + 7932, 0);
__storeI32($l8 + 7928, $l16);
F959::run(($l8 + 7928) & 0xFFFFFFFF, $l45, $l45, 749658649);
if (($addr = $l8 + 7944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t506 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l44 = $t506;
if (($addr = $l8 + 7936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t507 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t507;
if (($addr = $l8 + 7928) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t508 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t508;
} while (false);
__storeI328((($l16 + 579) & 0xFFFFFFFF), 1);
$l19 = ($l16 + 368) & 0xFFFFFFFF;
do {
$t509 = __loadI64((($l16 + 384) & 0xFFFFFFFF));
$t510 = ($t509 === 0);
if ($t510) { break 1; }
$t511 = __loadI6432U($l19);
F85::run($t511);
} while (false);
if (($addr = $l8 + 7024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t512 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 16, $t512);
if (($addr = $l8 + 7016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t513 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 8, $t513);
if (($addr = $l8 + 7008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t514 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19, $t514);
break 2;
} while (false);
$l33 = $l3;
} while (false);
__storeI64($l8 + 49480, 0);
__storeI64($l8 + 49472, 0);
__storeI64($l8 + 49464, 0);
$l14 = ($l16 + 88) & 0xFFFFFFFF;
$l15 = ($l16 + 80) & 0xFFFFFFFF;
$l11 = 0;
$l36 = 0;
$l38 = 0;
$l39 = 0;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t515 = ($l39 === $l41);
if ($t515) { break 2; }
$t516 = ($l45 === 0);
if ($t516) { break 3; }
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t517 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t518 = !(($l39 ^ \PHP_INT_MIN) < ($t517 ^ \PHP_INT_MIN));
if ($t518) { break 4; }
$l37 = (\is_int($v64 = $l39 + 1) ? $v64 : __add64($l39, 1));
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t519 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($t519 + (((($l39 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t520 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t520;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l19 = ((__mul32((($l20 & 0xFFFFFFFF)), 28)) + 22) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t521 = ($l40 !== $l20);
if ($t521) { break 1; }
$l39 = $l37;
continue 4;
} while (false);
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t522 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t522;
$l3 = ($l18 + $l19) & 0xFFFFFFFF;
$l9 = ($l19 + 28) & 0xFFFFFFFF;
$l19 = $l9;
$t523 = __loadI6416U($l3);
$l21 = $t523;
$t524 = (($l21 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t524) { continue 1; }
$l19 = $l9;
$l21 = (\is_int($v64 = $l39 + $l21) ? $v64 : __add64($l39, $l21));
$t525 = !(($l41 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t525) { continue 1; }
break;
}
$l21 = (\is_int($v64 = $l21 - $l41) ? $v64 : __sub64($l21, $l41));
$l2 = ((((($l21 ^ \PHP_INT_MIN) < (65534 ^ \PHP_INT_MIN))) ? $l21 : 65534) & 0xFFFFFFFF);
do {
$l19 = ((($l18 + $l9) & 0xFFFFFFFF) + 4294967246) & 0xFFFFFFFF;
if (($addr = $l19 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t526 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t526;
$l42 = $l3;
$t527 = __loadI6416U($l19 + 20);
$l21 = $t527;
$l27 = (\is_int($v64 = $l42 + $l21) ? $v64 : __add64($l42, $l21));
$t528 = !(($l38 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t528) { break 1; }
F1006::run(($l8 + 49464) & 0xFFFFFFFF, (\is_int($v64 = $l27 - $l38) ? $v64 : __sub64($l27, $l38)));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l8 + 49472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t529 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t529;
$t530 = !(($l36 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t530) { break 2; }
$t531 = F74::run(($l8 + 49464) & 0xFFFFFFFF, 2, 749658649);
__storeI3216($t531, 0);
continue 1;
}
} while (false);
if (($addr = $l8 + 49464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t532 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t532;
} while (false);
$l27 = (\is_int($v64 = $l36 - $l42) ? $v64 : __sub64($l36, $l42));
$l27 = ((($l36 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN))) ? 0 : $l27;
$l19 = ($l11 + (($l3 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l3 = $l2 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t533 = (((int)(($l21 === 0))) === 0);
if ($t533) { break 1; }
$l38 = $l36;
continue 3;
} while (false);
$t534 = ($l27 === 0);
if ($t534) { break 7; }
do {
if (($addr = $l19) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t535 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t536 = ($t535 >= $l3);
if ($t536) { break 1; }
__storeI3216($l19, $l2);
} while (false);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l19 = ($l19 + 2) & 0xFFFFFFFF;
continue 1;
}
break;
}
break;
}
} while (false);
$t537 = ($l45 === 0);
if ($t537) { break 4; }
do {
do {
$t538 = ($l44 === 0);
if ($t538) { break 1; }
$l20 = $l45;
$l3 = $l33;
break 2;
} while (false);
__storeI64($l8 + 7944, 0);
__storeI64($l8 + 7936, $l45);
$l3 = 0;
__storeI32($l8 + 7932, 0);
__storeI32($l8 + 7928, $l16);
F959::run(($l8 + 7928) & 0xFFFFFFFF, $l45, $l45, 749658649);
if (($addr = $l8 + 7944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t539 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l44 = $t539;
if (($addr = $l8 + 7936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t540 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t540;
if (($addr = $l8 + 7928) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t541 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t541;
} while (false);
$l19 = ($l16 + 248) & 0xFFFFFFFF;
do {
$t542 = __loadI64((($l16 + 264) & 0xFFFFFFFF));
$t543 = ($t542 === 0);
if ($t543) { break 1; }
$t544 = __loadI6432U($l19);
F85::run($t544);
} while (false);
if (($addr = $l8 + 49464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t545 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t545;
if (($addr = $l8 + 49472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t546 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t546;
if (($addr = $l8 + 49480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t547 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 16, $t547);
__storeI64($l19 + 8, $l27);
__storeI64($l19, $l21);
$t548 = ($l41 === 0);
if ($t548) { break 5; }
if (($addr = $l16 + 576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t549 = \ord($__bloodpdfEngineM[$addr]);
$t550 = ($t549 !== 1);
if ($t550) { break 5; }
if (($addr = $l16 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t551 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t552 = __loadI64((($l16 + 88) & 0xFFFFFFFF));
$l21 = $t552;
if (($addr = $l8 + 42904) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t553 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 42912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t554 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F522::run(($l8 + 7928) & 0xFFFFFFFF, (($l21 === 0)) ? 1298688 : $t551, $l21, (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1)), $l48, (($l47 === 0)) ? 1298688 : $l35, $l47, $t553, $t554, 1);
break 6;
} while (false);
F48::run(374829324, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(374829324, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(374829324, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(374829324, 170);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l8 + 7944, 0);
__storeI64($l8 + 7936, 0);
__storeI64($l8 + 7928, 0);
} while (false);
$l9 = ($l8 + 42648) & 0xFFFFFFFF;
$l19 = ($l0 + 7600) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 7616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t555 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t556 = ($t555 === 0);
if ($t556) { break 1; }
$t557 = __loadI6432U($l19);
F85::run($t557);
} while (false);
if (($addr = $l8 + 7944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t558 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 16, $t558);
if (($addr = $l8 + 7936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t559 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 8, $t559);
if (($addr = $l8 + 7928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t560 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19, $t560);
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t561 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t561;
__storeI64($l13, 0);
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t562 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t562;
__storeI64($l13 + 8, 0);
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t563 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t563;
__storeI64($l13 + 16, 0);
__storeI64($l8 + 35504, $l21);
__storeI64($l8 + 35512, $l27);
__storeI64($l8 + 35520, $l40);
__copy($__bloodpdfEngineM, ($l8 + 11464) & 0xFFFFFFFF, $l17, 104);
__fill($__bloodpdfEngineM, $l17, 0, 104);
if (($addr = $l8 + 43488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t564 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t564;
__storeI64($l8 + 43488, 0);
if (($addr = $l8 + 43496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t565 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t565;
__storeI64($l8 + 43496, 0);
if (($addr = $l8 + 43504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t566 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t566;
__storeI64($l8 + 43504, 0);
__storeI64($l8 + 49432, $l40);
__storeI64($l8 + 49424, $l27);
__storeI64($l8 + 49416, $l21);
__copy($__bloodpdfEngineM, ($l8 + 11152) & 0xFFFFFFFF, $l9, 312);
__fill($__bloodpdfEngineM, $l9, 0, 312);
$l19 = ($l8 + 43208) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 10976) & 0xFFFFFFFF, $l19, 176);
__fill($__bloodpdfEngineM, $l19, 0, 176);
$l19 = ($l8 + 42960) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 10728) & 0xFFFFFFFF, $l19, 248);
__fill($__bloodpdfEngineM, $l19, 0, 248);
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t567 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t567;
__storeI64($l12, 0);
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t568 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t568;
__storeI64($l12 + 8, 0);
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t569 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t569;
__storeI64($l12 + 16, 0);
__storeI64($l8 + 49408, $l40);
__storeI64($l8 + 49400, $l27);
__storeI64($l8 + 49392, $l21);
__copy($__bloodpdfEngineM, ($l8 + 7928) & 0xFFFFFFFF, ($l8 + 35752) & 0xFFFFFFFF, 2528);
__storeI64($l8 + 10496, $l44);
__storeI64($l8 + 10488, $l20);
__storeI32($l8 + 10484, $l3);
__storeI32($l8 + 10480, $l16);
__storeI64($l8 + 10472, $l46);
__storeI64($l8 + 10464, $l47);
__storeI32($l8 + 10460, $l30);
__storeI32($l8 + 10456, $l35);
__copy($__bloodpdfEngineM, ($l8 + 10504) & 0xFFFFFFFF, ($l8 + 35528) & 0xFFFFFFFF, 224);
if (($addr = $l8 + 43584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t570 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t570;
__storeI64($l8 + 43584, 0);
if (($addr = $l8 + 43592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t571 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t571;
__storeI64($l8 + 43592, 0);
if (($addr = $l8 + 43600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t572 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t572;
__storeI64($l8 + 43600, 0);
__storeI64($l8 + 49384, $l27);
__storeI64($l8 + 49376, $l21);
__storeI64($l8 + 49368, $l20);
if (($addr = $l8 + 43608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t573 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t573;
__storeI64($l8 + 43608, 0);
if (($addr = $l8 + 43616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t574 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t574;
__storeI64($l8 + 43616, 0);
if (($addr = $l8 + 43624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t575 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t575;
__storeI64($l8 + 43624, 0);
__storeI64($l8 + 49360, $l27);
__storeI64($l8 + 49352, $l21);
__storeI64($l8 + 49344, $l20);
$l19 = ($l8 + 41088) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 7008) & 0xFFFFFFFF, $l19, 920);
__fill($__bloodpdfEngineM, $l19, 0, 920);
F1128::run(($l8 + 26008) & 0xFFFFFFFF, ($l8 + 11464) & 0xFFFFFFFF, ($l8 + 49416) & 0xFFFFFFFF, ($l8 + 11152) & 0xFFFFFFFF, ($l8 + 10976) & 0xFFFFFFFF, ($l8 + 10728) & 0xFFFFFFFF, ($l8 + 49392) & 0xFFFFFFFF, ($l8 + 7928) & 0xFFFFFFFF, ($l8 + 48248) & 0xFFFFFFFF, $l22, $l6, ($l8 + 35504) & 0xFFFFFFFF, $l7, ($l8 + 49368) & 0xFFFFFFFF, ($l8 + 49344) & 0xFFFFFFFF, ($l8 + 7008) & 0xFFFFFFFF);
} while (false);
F359::run(($l8 + 48248) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 26008) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t576 = \ord($__bloodpdfEngineM[$addr]);
$t577 = ($t576 === 0);
if ($t577) { break 1; }
__copy($__bloodpdfEngineM, ($l8 + 30760) & 0xFFFFFFFF, ((($l8 + 26008) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 4744);
F2273::run(($l8 + 30760) & 0xFFFFFFFF, 0);
F2276::run(($l8 + 30760) & 0xFFFFFFFF, $l29);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t578 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 26000, $t578);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t579 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 25992, $t579);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t580 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 25984, $t580);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t581 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 25976, $t581);
F2288::run(($l8 + 24848) & 0xFFFFFFFF, ($l8 + 30760) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l8 + 6440) & 0xFFFFFFFF, ($l8 + 24848) & 0xFFFFFFFF, 568);
F2289::run(($l8 + 6440) & 0xFFFFFFFF, ($l8 + 24848) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 6440) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t582 = \ord($__bloodpdfEngineM[$addr]);
$t583 = ($t582 === 0);
if ($t583) { break 1; }
$l19 = ((($l8 + 24848) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 25696) & 0xFFFFFFFF, $l19, 280);
__fill($__bloodpdfEngineM, $l19, 0, 280);
if (($addr = $l8 + 25152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t584 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 25688, $t584);
if (($addr = $l8 + 25144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t585 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 25680, $t585);
if (($addr = $l8 + 25136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t586 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 25672, $t586);
__storeI64($l8 + 25136, 0);
__storeI64($l8 + 25144, 0);
__storeI64($l8 + 25152, 0);
$l19 = ($l8 + 25160) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 25544) & 0xFFFFFFFF, $l19, 128);
__fill($__bloodpdfEngineM, $l19, 0, 128);
$l19 = ($l8 + 25288) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 25416) & 0xFFFFFFFF, $l19, 128);
__fill($__bloodpdfEngineM, $l19, 0, 128);
do {
$t587 = $l4 & 1;
if ($t587) { break 1; }
if (($addr = $l8 + 35304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t588 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t589 = ($t588 === 0);
if ($t589) { break 1; }
if (($addr = $l8 + 25848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t590 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t590;
__storeI64($l0 + 5528, $l20);
if (($addr = $l8 + 25872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t591 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t591;
__storeI64($l0 + 5536, $l21);
if (($addr = $l8 + 25904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t592 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t592;
if (($addr = $l8 + 25896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t593 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = (($l27 < -6917529027641081856)) ? (((($l27 >> 56) & 255)) & 31) : $t593;
__storeI64($l0 + 5544, $l27);
if (($addr = $l5 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t594 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 26000, $t594);
if (($addr = $l8 + 26000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t595 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 5552, $t595);
__storeI64($l8 + 25984, $l21);
__storeI64($l8 + 25976, $l20);
__storeI64($l8 + 25992, $l27);
} while (false);
$l19 = ($l8 + 47424) & 0xFFFFFFFF;
F2290::run($l28, ($l8 + 25696) & 0xFFFFFFFF, ($l8 + 25976) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 47440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t596 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t597 = ($t596 === 0);
if ($t597) { break 1; }
$t598 = __loadI6432U($l8 + 47424);
F85::run($t598);
} while (false);
if (($addr = $l8 + 25688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t599 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 16, $t599);
if (($addr = $l8 + 25680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t600 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 8, $t600);
if (($addr = $l8 + 25672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t601 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19, $t601);
F622::run($l31);
__copy($__bloodpdfEngineM, $l31, ($l8 + 25544) & 0xFFFFFFFF, 128);
F622::run($l32);
__copy($__bloodpdfEngineM, $l32, ($l8 + 25416) & 0xFFFFFFFF, 128);
if (($addr = $l8 + 25976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t602 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t602;
F2291::run(($l8 + 45128) & 0xFFFFFFFF, $l20);
F2292::run(($l8 + 30760) & 0xFFFFFFFF, $l20);
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 3600) & 0xFFFFFFFF, ($l8 + 45128) & 0xFFFFFFFF, 2840);
do {
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t603 = \ord($__bloodpdfEngineM[$addr]);
$t604 = ($t603 !== 1);
if ($t604) { break 1; }
F2293::run($l0);
} while (false);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, ($l0 + 1) & 0xFFFFFFFF, ($l8 + 3593) & 0xFFFFFFFF, 2847);
$t605 = F74::run(($l0 + 7528) & 0xFFFFFFFF, 4744, 551279577);
__copy($__bloodpdfEngineM, $t605, ($l8 + 30760) & 0xFFFFFFFF, 4744);
if (($addr = $l0 + 7552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t606 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 7560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t607 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 7568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t608 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F315::run($t606, $t607, $t608);
__storeI328($l0 + 7674, ($l4 ^ 4294967295) & 1);
__storeI32($l0 + 7664, $l1);
if (($addr = $l8 + 35520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t609 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7568, $t609);
if (($addr = $l8 + 35512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t610 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7560, $t610);
if (($addr = $l8 + 35504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t611 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7552, $t611);
if (($addr = $l8 + 25976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t612 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7496, $t612);
if (($addr = $l8 + 25984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t613 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7504, $t613);
if (($addr = $l8 + 25992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t614 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7512, $t614);
if (($addr = $l8 + 26000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t615 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 7520, $t615);
do {
if (($addr = $l0 + 6776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t616 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t617 = ($t616 < 1);
if ($t617) { break 1; }
F64::run(($l0 + 6760) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 6764, 0);
__storeI32($l0 + 6760, 1097352);
__storeI64($l0 + 6772, 0);
__storeI32($l0 + 6780, 0);
__storeI328($l0 + 7673, 1);
break 2;
} while (false);
if (($addr = $l8 + 35504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t618 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 35512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t619 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 35520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t620 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F315::run($t618, $t619, $t620);
F1785::run(($l8 + 45128) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l0 + 7673) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t621 = \ord($__bloodpdfEngineM[$addr]);
$t622 = $t621;
if ($t622) { break 1; }
do {
if (($addr = $l0 + 6968) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t623 = \ord($__bloodpdfEngineM[$addr]);
$t624 = ($t623 !== 1);
if ($t624) { break 1; }
F2271::run(($l0 + 6968) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 6968, 0);
$l20 = 0;
F1146::run($l29, 0);
__storeI328($l6 + 96, 0);
__storeI328($l0 + 5703, 1);
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t625 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t625;
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t626 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t626;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t627 = ($l20 === 14);
if ($t627) { break 2; }
$t628 = ($l21 === $l20);
if ($t628) { break 5; }
__storeI328($l19, 0);
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
continue 1;
}
} while (false);
do {
if (($addr = $l6 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t629 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t630 = ($t629 === 0);
if ($t630) { break 1; }
__storeI64($l6 + 80, 0);
} while (false);
if (($addr = $l6 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t631 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t631;
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t632 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t632;
$l3 = ($l11 + (__mul32((($l27 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF;
$l39 = 0;
$l20 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l19 = $l3;
$l21 = $l20;
$l40 = (\is_int($v64 = $l27 + $l21) ? $v64 : __add64($l27, $l21));
$t633 = ($l40 === 0);
if ($t633) { break 2; }
$l20 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$l3 = ($l19 + 4294965672) & 0xFFFFFFFF;
$t634 = __loadI328U((($l19 + 4294967287) & 0xFFFFFFFF));
$t635 = $t634;
if ($t635) { continue 1; }
break;
}
$l39 = __add64(((\is_int($v64 = $l27 + $l20) ? $v64 : __add64($l27, $l20))), 1);
} while (false);
do {
$t636 = !(($l39 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t636) { break 1; }
$l20 = (\is_int($v64 = 0 - $l21) ? $v64 : __sub64(0, $l21));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t637 = ($l20 === 0);
if ($t637) { break 2; }
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1));
F2295::run($l19);
$l19 = ($l19 + 1624) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l6 + 32, $l39);
if (($addr = $l6 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t638 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t638;
$l20 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
if (($addr = $l6 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t639 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = ((((__mul32((($l21 & 0xFFFFFFFF)), 56)) + $t639) & 0xFFFFFFFF) + 4294967240) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t640 = ($l20 === -1);
if ($t640) { break 2; }
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t641 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t642 = (($t641 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t642) { break 2; }
__storeI64($l6 + 56, $l20);
$l19 = ($l19 + 4294967240) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1));
continue 1;
}
} while (false);
$l27 = ((($l27 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN))) ? $l27 : $l40;
$l21 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l40 = ((($l27 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? $l21 : $l27;
$l3 = ($l11 + (__mul32((($l21 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l19 = $l3;
$l20 = $l21;
$t643 = ($l27 === $l20);
if ($t643) { break 3; }
$t644 = ($l40 === $l20);
if ($t644) { break 6; }
__storeI3216((($l19 + 1610) & 0xFFFFFFFF), 0);
do {
$l9 = ($l19 + 1616) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t645 = \ord($__bloodpdfEngineM[$addr]);
$t646 = $t645;
if ($t646) { break 1; }
$l21 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$l3 = ($l19 + 1624) & 0xFFFFFFFF;
$t647 = __loadI64((($l19 + 1168) & 0xFFFFFFFF));
$t648 = !((1 ^ \PHP_INT_MIN) < ($t647 ^ \PHP_INT_MIN));
if ($t648) { continue 2; }
} while (false);
break;
}
$l21 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
__fill($__bloodpdfEngineM, ($l8 + 49488) & 0xFFFFFFFF, 0, 128);
F291::run(($l8 + 49488) & 0xFFFFFFFF, 0, 0);
$l3 = ($l19 + 792) & 0xFFFFFFFF;
F622::run($l3);
__copy($__bloodpdfEngineM, $l3, ($l8 + 49488) & 0xFFFFFFFF, 128);
F75::run(($l8 + 48) & 0xFFFFFFFF, 0, 0, 0, 2, 651248161);
if (($addr = $l8 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t649 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t649;
if (($addr = $l8 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t650 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t650;
__storeI3216($l3, 0);
do {
$l10 = ($l19 + 1176) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t651 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t652 = ($t651 === 0);
if ($t652) { break 1; }
$t653 = __loadI6432U((($l19 + 1160) & 0xFFFFFFFF));
F85::run($t653);
} while (false);
__storeI64($l10, $l20);
__storeI64((($l19 + 1168) & 0xFFFFFFFF), 1);
__storeI32((($l19 + 1164) & 0xFFFFFFFF), 0);
__storeI32((($l19 + 1160) & 0xFFFFFFFF), $l3);
F75::run(($l8 + 32) & 0xFFFFFFFF, 0, 0, 0, 2, 651248161);
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t654 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t654;
if (($addr = $l8 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t655 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t655;
__storeI3216($l3, 65535);
do {
$l10 = ($l19 + 1200) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t656 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t657 = ($t656 === 0);
if ($t657) { break 1; }
$t658 = __loadI6432U((($l19 + 1184) & 0xFFFFFFFF));
F85::run($t658);
} while (false);
__storeI328((($l19 + 1608) & 0xFFFFFFFF), 0);
__storeI64($l10, $l20);
__storeI64((($l19 + 1192) & 0xFFFFFFFF), 1);
__storeI32((($l19 + 1188) & 0xFFFFFFFF), 0);
__storeI32((($l19 + 1184) & 0xFFFFFFFF), $l3);
F75::run(($l8 + 16) & 0xFFFFFFFF, 0, 0, 0, 4, 651248161);
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t659 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t659;
if (($addr = $l8 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t660 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t660;
__storeI32($l3, 0);
do {
$l10 = ($l19 + 1224) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t661 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t662 = ($t661 === 0);
if ($t662) { break 1; }
$t663 = __loadI6432U((($l19 + 1208) & 0xFFFFFFFF));
F85::run($t663);
} while (false);
__storeI64($l10, $l20);
__storeI64((($l19 + 1216) & 0xFFFFFFFF), 1);
__storeI32((($l19 + 1212) & 0xFFFFFFFF), 0);
__storeI32((($l19 + 1208) & 0xFFFFFFFF), $l3);
$l3 = ($l19 + 1232) & 0xFFFFFFFF;
do {
$t664 = __loadI64((($l19 + 1248) & 0xFFFFFFFF));
$t665 = ($t664 === 0);
if ($t665) { break 1; }
$t666 = __loadI6432U($l3);
F85::run($t666);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l19 + 1256) & 0xFFFFFFFF;
do {
$t667 = __loadI64((($l19 + 1272) & 0xFFFFFFFF));
$t668 = ($t667 === 0);
if ($t668) { break 1; }
$t669 = __loadI6432U($l3);
F85::run($t669);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l19 + 1280) & 0xFFFFFFFF;
do {
$t670 = __loadI64((($l19 + 1296) & 0xFFFFFFFF));
$t671 = ($t670 === 0);
if ($t671) { break 1; }
$t672 = __loadI6432U($l3);
F85::run($t672);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l19 + 1304) & 0xFFFFFFFF;
do {
$t673 = __loadI64((($l19 + 1320) & 0xFFFFFFFF));
$t674 = ($t673 === 0);
if ($t674) { break 1; }
$t675 = __loadI6432U($l3);
F85::run($t675);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l19 + 1328) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t676 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($l19 + 1336) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t677 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = ($l19 + 1344) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t678 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t676, $t677, $t678);
__storeI64($l18, 0);
__storeI64($l10, 0);
__storeI64($l3, 0);
F75::run($l8, 0, 0, 0, 1, 651248161);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t679 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t679;
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t680 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t680;
__storeI328($l10, 0);
do {
$l3 = ($l19 + 1368) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t681 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t682 = ($t681 === 0);
if ($t682) { break 1; }
$t683 = __loadI6432U((($l19 + 1352) & 0xFFFFFFFF));
F85::run($t683);
} while (false);
__storeI64($l3, $l20);
__storeI64((($l19 + 1360) & 0xFFFFFFFF), 1);
$l3 = 0;
__storeI32((($l19 + 1356) & 0xFFFFFFFF), 0);
__storeI32((($l19 + 1352) & 0xFFFFFFFF), $l10);
$l10 = ($l19 + 920) & 0xFFFFFFFF;
F316::run($l10);
__fill($__bloodpdfEngineM, $l10, 0, 128);
$l20 = 0;
$l18 = ($l19 + 1384) & 0xFFFFFFFF;
$l0 = ($l19 + 1376) & 0xFFFFFFFF;
$l2 = ($l19 + 1392) & 0xFFFFFFFF;
$l12 = ($l19 + 1380) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t684 = ($l20 === 128);
if ($t684) { break 2; }
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t685 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t685;
$t686 = !(($l20 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t686) { break 8; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t687 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t687;
do {
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t688 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t689 = ($t688 !== 0);
if ($t689) { break 1; }
__storeI64($l8 + 7944, 0);
__storeI64($l8 + 7936, $l40);
__storeI32($l8 + 7932, 0);
__storeI32($l8 + 7928, $l10);
F1328::run(($l8 + 7928) & 0xFFFFFFFF, $l40, $l40, 651248161);
if (($addr = $l8 + 7928) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t690 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t690;
if (($addr = $l8 + 7936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t691 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t691;
if (($addr = $l8 + 7944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t692 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t692);
__storeI64($l18, $l40);
__storeI32($l12, 0);
__storeI32($l0, $l10);
} while (false);
__storeI3216((($l10 + $l3) & 0xFFFFFFFF), 0);
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$l3 = ($l3 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l10 = ($l19 + 1408) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t693 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t693;
$l20 = 0;
$l3 = 0;
$l18 = ($l19 + 1400) & 0xFFFFFFFF;
$l0 = ($l19 + 1416) & 0xFFFFFFFF;
$l2 = ($l19 + 1404) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t694 = ($l40 === $l20);
if ($t694) { break 2; }
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t695 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t695;
$t696 = !(($l20 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t696) { break 9; }
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t697 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t697;
do {
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t698 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t699 = ($t698 !== 0);
if ($t699) { break 1; }
__storeI64($l8 + 7944, 0);
__storeI64($l8 + 7936, $l39);
__storeI32($l8 + 7932, 0);
__storeI32($l8 + 7928, $l19);
F1328::run(($l8 + 7928) & 0xFFFFFFFF, $l39, $l39, 651248161);
if (($addr = $l8 + 7928) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t700 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t700;
if (($addr = $l8 + 7936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t701 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t701;
if (($addr = $l8 + 7944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t702 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t702);
__storeI64($l10, $l39);
__storeI32($l2, 0);
__storeI32($l18, $l19);
} while (false);
__storeI3216((($l19 + $l3) & 0xFFFFFFFF), 0);
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$l3 = ($l3 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI328($l9, 0);
continue 1;
}
} while (false);
F2251::run(($l8 + 38280) & 0xFFFFFFFF);
if (($addr = $l8 + 24848) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t703 = \ord($__bloodpdfEngineM[$addr]);
$t704 = ($t703 !== 1);
if ($t704) { break 1; }
F2294::run(($l8 + 24848) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 49616) & 0xFFFFFFFF;
return;
} while (false);
F48::run(325624080, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(325624080, 93);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(325624080, 220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(325624080, 237);
throw new \RuntimeException('wasm trap: unreachable');
}
}
