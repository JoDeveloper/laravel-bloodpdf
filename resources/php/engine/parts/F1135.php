<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1135 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0;
$l5 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = namespace\__loadI64($l1 + 2280);
$l6 = (namespace\__loadI32($l2 + 88));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B37; }
$t3 = namespace\__loadI64($l1 + 1568);
$l7 = (namespace\__loadI32($l2 + 84));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B36; }
$l8 = ($l1 + 2144) & 0xFFFFFFFF;
$l9 = ($l1 + 1304) & 0xFFFFFFFF;
$l10 = ((namespace\__loadI32($l1 + 2272)) + ((($l6 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = (namespace\__loadF64($l10 + 64));
$l12 = (namespace\__loadF64($l10 + 48));
$l13 = (namespace\__loadF64($l10 + 80));
$l14 = (namespace\__loadF64($l10 + 32));
$l10 = ((namespace\__loadI32($l1 + 1560)) + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = 0;
$l16 = $l4 & 1;
if (($l16)) { goto B63; }
$t13 = namespace\__loadI32($l1 + 2616);
$l17 = (namespace\__loadI64($l1 + 2624));
$l15 = (F645::run($l2, $l9, (($l17 === 0)) ? 1299392 : $t13, $l17));
B63:
$l14 = $l11 + $l14;
$t16 = namespace\__loadI32($l1 + 2616);
$l17 = (namespace\__loadI64($l1 + 2624));
$l18 = (F453::run($l2, $l9, $l8, (($l17 === 0)) ? 1299392 : $t16, $l17));
$l19 = (namespace\__loadI328U($l10 + 3085));
$t20 = namespace\__loadI32($l1 + 2616);
$l17 = (namespace\__loadI64($l1 + 2624));
F459::run(($l5 + 80) & 0xFFFFFFFF, $l2, $l8, (($l17 === 0)) ? 1299392 : $t20, $l17);
$l20 = (namespace\__loadF64($l2));
$l21 = (namespace\__loadF64($l5 + 96));
$l22 = (namespace\__loadF64($l5 + 80));
if (($l16)) { goto B91; }
$l8 = (namespace\__loadI328U($l10 + 3082));
if (((((F466::run($l8)) & 1) === 0))) { goto B94; }
F610::run($l1, $l8);
B94:
if (((((int)(($l14 > (0.0)))) === 0))) { goto B91; }
$t30 = namespace\f464($l1);
if (((((int)(($l14 > $t30))) === 0))) { goto B91; }
if (((namespace\__loadI328U($l1 + 3270)) & 1)) { goto B91; }
F467::run($l1);
B91:
$l16 = (namespace\__loadI32($l1 + 3224));
$l23 = (namespace\__loadF64($l1 + 3144));
$t36 = F457::run($l1);
F458::run($l1, $l2, $l16, $l23 + $t36);
if (((($l4 & 1) === 0))) { goto B119; }
$l24 = (namespace\__loadF64($l1 + 3184));
$l25 = (namespace\__loadF64($l1 + 3176));
$l26 = (namespace\__loadI32($l1 + 3232));
$l27 = 0;
goto B118;
B119:
if (((namespace\__loadI328U($l10 + 3036)))) { goto B133; }
if (((F169::run($l10)) & 1)) { goto B133; }
if (((namespace\__loadI328U($l10 + 3046)))) { goto B133; }
if ((((namespace\__loadI328U($l10 + 3047)) !== 1))) { goto B132; }
B133:
$l8 = ($l1 + 3184) & 0xFFFFFFFF;
$l28 = ($l1 + 3176) & 0xFFFFFFFF;
$l29 = ($l1 + 3232) & 0xFFFFFFFF;
$l24 = (namespace\__loadF64($l1 + 3184));
$l25 = (namespace\__loadF64($l1 + 3176));
$l26 = (namespace\__loadI32($l1 + 3232));
goto B131;
B132:
$l24 = (namespace\__loadF64($l1 + 3184));
$l25 = (namespace\__loadF64($l1 + 3176));
$l26 = (namespace\__loadI32($l1 + 3232));
$l27 = 0;
if ((((namespace\__loadI328U($l10 + 3048)) !== 1))) { goto B118; }
$l8 = ($l1 + 3184) & 0xFFFFFFFF;
$l28 = ($l1 + 3176) & 0xFFFFFFFF;
$l29 = ($l1 + 3232) & 0xFFFFFFFF;
B131:
namespace\__storeI32($l29, $l16);
namespace\__storeF64($l28, $l11 + $l23);
$t57 = namespace\__loadF64($l2 + 8);
namespace\__storeF64($l8, $l11 + $t57);
$l27 = 1;
B118:
$t58 = namespace\__loadI64($l1 + 2648);
if ((!(($l16 ^ \PHP_INT_MIN) < ($t58 ^ \PHP_INT_MIN)))) { goto B35; }
$l30 = (namespace\__loadI64((((((namespace\__loadI32($l1 + 2640)) + ((($l16 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF)));
$l8 = $l15 | $l18;
if (((($l8 & 1) === 0))) { goto B185; }
F647::run(($l5 + 56) & 0xFFFFFFFF, $l1, $l16);
goto B184;
B185:
namespace\__zero24($l5 + 56);
B184:
$l11 = (namespace\__loadF64($l1 + 3160));
$l31 = (namespace\__loadF64($l1 + 3152));
$l18 = 0;
$t65 = namespace\__loadI328U($l1 + 3276);
if ((((($l8 & $t65) & 1) === 0))) { goto B201; }
if (((namespace\__loadI32($l1 + 3248)))) { goto B201; }
$t69 = namespace\__loadI32($l1 + 2616);
$l17 = (namespace\__loadI64($l1 + 2624));
$l18 = (F646::run($l2, $l9, (($l17 === 0)) ? 1299392 : $t69, $l17)) ^ 1;
B201:
$l32 = $l8 & ($l18 ^ 1);
if (((($l32 & 1) === 0))) { goto B214; }
$l9 = ((namespace\__loadI32($l1 + 3248)) + 1) & 0xFFFFFFFF;
if ((($l9 === 0))) { goto B34; }
namespace\__storeI32($l1 + 3248, $l9);
B214:
$l33 = 0.0;
$l9 = (namespace\__loadI32($l2 + 92));
if ((($l9 === 4294967295))) { goto B225; }
$t77 = namespace\__loadI64($l1 + 2624);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t77 ^ \PHP_INT_MIN)))) { goto B225; }
$l33 = (namespace\__loadF64((((((namespace\__loadI32($l1 + 2616)) + ((($l9 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 632) & 0xFFFFFFFF)));
B225:
$l12 = $l13 + $l12;
$l15 = $l15 & 1;
$l28 = (int)(((namespace\__loadI328U((($l10 + 1464) & 0xFFFFFFFF))) === 0));
$l29 = (namespace\__loadI328U($l2 + 103));
$l34 = (namespace\__loadI328U($l2 + 102));
if (((($l18 & 1) === 0))) { goto B245; }
$l10 = 0;
$l35 = 0;
$l17 = (namespace\__loadI64($l5 + 64));
if ((($l17 === 0))) { goto B250; }
namespace\f78(($l5 + 8) & 0xFFFFFFFF, 0, 0, 0, 8, $l17, 0, 3297096485);
$l10 = (namespace\__loadI32($l5 + 8));
$l35 = (namespace\__loadI64($l5 + 24));
B250:
namespace\__store24($l5 + 32, $l35, 0, $l10);
$l10 = (namespace\__loadI32($l5 + 56));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === 0))) { goto B267; }
$l35 = (namespace\__loadI64($l10));
namespace\__storeI64((namespace\f74(($l5 + 32) & 0xFFFFFFFF, 8, 3297096485)), $l35);
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : namespace\__add64($l17, -1));
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
B267:
$l10 = (namespace\f255(($l1 + 3000) & 0xFFFFFFFF, 240, 3297096485));
namespace\__storeI64($l10 + 32, 0);
namespace\__storeI64($l10 + 40, 0);
namespace\__storeI64($l10 + 48, 0);
namespace\__storeI328($l10 + 103, $l29);
namespace\__storeI328($l10 + 102, $l34);
namespace\__storeI3216($l10 + 100, 0);
namespace\__storeI32($l10 + 96, 0);
namespace\__storeI32($l10 + 92, $l9);
namespace\__storeI32($l10 + 88, $l6);
namespace\__storeI32($l10 + 84, $l7);
namespace\__storeI32($l10 + 80, 0);
namespace\__storeI64($l10 + 72, -4167731427214848790);
namespace\__storeI64($l10 + 64, 0);
namespace\__storeI64($l10 + 56, -4167731427214848790);
namespace\__storeI64($l10 + 24, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l10, (namespace\__loadI64($l2)));
namespace\__storeF64($l10 + 160, $l3);
namespace\__storeI32($l10 + 224, $l16);
namespace\__storeF64($l10 + 168, $l23);
namespace\__storeI64($l10 + 176, $l30);
namespace\__storeI64($l10 + 128, (namespace\__loadI64($l5 + 104)));
namespace\__storeI64($l10 + 120, (namespace\__loadI64($l5 + 96)));
namespace\__storeI64($l10 + 112, (namespace\__loadI64($l5 + 88)));
namespace\__storeI64($l10 + 104, (namespace\__loadI64($l5 + 80)));
namespace\__storeI64($l10 + 136, (namespace\__loadI64($l5 + 32)));
namespace\__storeI64($l10 + 144, (namespace\__loadI64($l5 + 40)));
namespace\__storeI64($l10 + 152, (namespace\__loadI64($l5 + 48)));
namespace\__storeI328($l10 + 233, $l19);
namespace\__storeI328($l10 + 232, $l15);
namespace\__storeF64($l10 + 192, $l12);
namespace\__storeF64($l10 + 184, $l14);
namespace\__storeF64($l10 + 200, $l33);
namespace\__storeI328($l10 + 234, $l28);
namespace\__storeF64($l10 + 208, $l31);
namespace\__storeF64($l10 + 216, $l11);
namespace\__storeI32($l10 + 228, 0);
$t105 = namespace\__loadI64($l1 + 3008);
namespace\__storeI64($l1 + 3008, (\is_int($v64 = $t105 + 1) ? $v64 : namespace\__add64($t105, 1)));
B245:
$l10 = $l4 ^ 1;
if (((($l19 & 1) === 0))) { goto B336; }
namespace\__storeF64($l1 + 3160, $l12 + $l11);
namespace\__storeF64($l1 + 3152, $l14 + $l31);
B336:
if ((((($l8 | $l10) & 1) === 0))) { goto B342; }
$t108 = namespace\__loadF64($l1 + 3144);
namespace\__storeF64($l1 + 3144, $l14 + $t108);
if (((((int)(($l14 > (0.0)))) === 0))) { goto B342; }
namespace\__storeI328($l1 + 3270, 0);
B342:
if ((((namespace\__loadI3216U($l2 + 100)) === 0))) { goto B351; }
F648::run($l1, $l2, $l3, $l23, $l14);
B351:
$l4 = 1;
if ((($l8 | $l19) & 1)) { goto B358; }
$t113 = namespace\__loadI328U($l1 + 3268);
$l4 = $l10 & $t113;
B358:
namespace\__zero24($l0 + 128);
namespace\__storeI64($l0 + 32, 0);
namespace\__storeI64($l0 + 40, 0);
namespace\__storeI64($l0 + 48, 0);
namespace\__storeF64($l0 + 168, $l21);
namespace\__storeF64($l0 + 152, $l3);
namespace\__storeI328($l0 + 103, $l29);
namespace\__storeI328($l0 + 102, $l34);
namespace\__storeI3216($l0 + 100, 0);
namespace\__storeI32($l0 + 96, 0);
namespace\__storeI32($l0 + 92, $l9);
namespace\__storeI32($l0 + 88, $l6);
namespace\__storeI32($l0 + 84, $l7);
namespace\__storeI32($l0 + 80, 0);
namespace\__storeI64($l0 + 72, -4167731427214848790);
namespace\__storeI64($l0 + 64, 0);
namespace\__storeI64($l0 + 56, -4167731427214848790);
namespace\__storeI64($l0, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l2 + 24)));
namespace\__storeI328($l0 + 256, $l4 & 1);
$l3 = $l22 - $l20;
namespace\__storeF64($l0 + 160, $l3);
namespace\__storeI64($l0 + 184, $l30);
namespace\__storeF64($l0 + 176, $l23);
namespace\__storeI32($l0 + 248, $l16);
namespace\__storeI328($l0 + 258, $l19);
namespace\__storeI328($l0 + 257, $l15);
namespace\__storeF64($l0 + 200, $l12);
namespace\__storeF64($l0 + 192, $l14);
namespace\__storeI328($l0 + 259, $l28);
namespace\__storeF64($l0 + 208, $l33);
namespace\__storeI328($l0 + 263, $l27);
namespace\__storeI328($l0 + 262, $l32 & 1);
namespace\__storeI328($l0 + 261, $l18 & 1);
namespace\__storeF64($l0 + 224, $l11);
namespace\__storeF64($l0 + 216, $l31);
namespace\__storeI328($l0 + 260, $l8 & 1);
namespace\__storeI64($l0 + 120, (namespace\__loadI64($l5 + 72)));
namespace\__storeI64($l0 + 112, (namespace\__loadI64($l5 + 64)));
namespace\__storeI64($l0 + 104, (namespace\__loadI64($l5 + 56)));
namespace\__storeF64($l0 + 232, $l25);
namespace\__storeI32($l0 + 252, $l26);
namespace\__storeF64($l0 + 240, $l24);
namespace\__storeF64($l0 + 264, $l3);
namespace\__storeF64($l0 + 272, $l21);
$__bloodpdfEngineG0 = ($l5 + 112) & 0xFFFFFFFF;
return;
B37:
namespace\f48(1648548242, 1);
namespace\__trap();
B36:
namespace\f48(1648548242, 9);
namespace\__trap();
B35:
namespace\f48(1648548242, 180);
namespace\__trap();
B34:
namespace\f45(1648548242, 230);
namespace\__trap();
}
}
