<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F755 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = (namespace\__loadI64((($l2 + 264) & 0xFFFFFFFF)));
$l11 = (namespace\__loadI32($l1 + 84));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B34; }
$l12 = (namespace\__loadI32((($l2 + 256) & 0xFFFFFFFF)));
F87::run(($l9 + 120) & 0xFFFFFFFF, $l1, $l3);
$l13 = (namespace\__loadF64($l9 + 128));
namespace\__storeF64($l9 + 392, $l13);
$l14 = (namespace\__loadF64($l9 + 120));
namespace\__storeF64($l9 + 384, $l14);
$t6 = namespace\__loadF64($l9 + 144);
namespace\__storeF64($l9 + 408, $l13 + $t6);
$t7 = namespace\__loadF64($l9 + 136);
namespace\__storeF64($l9 + 400, $l14 + $t7);
$t8 = namespace\__loadI64($l3 + 136);
$l15 = (namespace\__loadI32($l1 + 88));
if ((!(($l15 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN)))) { goto B33; }
$l16 = ($l12 + ((($l11 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l17 = (namespace\__loadI328U((($l16 + 3062) & 0xFFFFFFFF))) & 3;
$l11 = ((namespace\__loadI32($l3 + 128)) + ((($l15 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l18 = (namespace\__loadF64($l11 + 56));
$l19 = (namespace\__loadF64($l11 + 48));
$l20 = (namespace\__loadF64($l11 + 40));
$l21 = (namespace\__loadF64($l11 + 32));
F446::run(($l9 + 352) & 0xFFFFFFFF, $l1, $l3, $l5, $l6);
$l13 = (namespace\__loadF64($l9 + 352));
$l22 = $l13 + (-0.01);
$t18 = namespace\__loadF64($l9 + 368);
$l23 = ($l13 + $t18) + (0.01);
$l24 = (namespace\__loadI3216U($l1 + 104));
$l25 = $l24 & 65535;
$l26 = (namespace\__loadI6432U($l1 + 100));
$l27 = ($l1 + 40) & 0xFFFFFFFF;
$l28 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l25 === $l28))) { goto B85; }
$l29 = (\is_int($v64 = $l26 + $l28) ? $v64 : namespace\__add64($l26, $l28));
$l30 = (($l29 >> 9) & 36028797018963967);
$t22 = namespace\__loadI64($l4 + 8);
if ((!(($l30 ^ \PHP_INT_MIN) < ($t22 ^ \PHP_INT_MIN)))) { goto B32; }
$l31 = $l29 & 511;
$l11 = ((namespace\__loadI32($l4)) + (namespace\__mul32((($l30 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t25 = namespace\__loadI64($l11 + 8);
if ((!(($l31 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN)))) { goto B31; }
$t28 = namespace\__loadI3216U((((namespace\__loadI32($l11)) + (((($l31 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 30);
F137::run(($l9 + 332) & 0xFFFFFFFF, $l4, $t28);
$l11 = (namespace\__loadI3216U($l9 + 340));
$l32 = (namespace\__loadF32($l9 + 332));
$l14 = (F110::run($l7, $l11, $l32));
$l13 = (F570::run($l4, $l29));
$l33 = (F84::run($l4, $l29));
$l34 = (F126::run($l4, $l29));
$l35 = (F84::run($l4, $l29));
$l32 = (F111::run($l7, $l11, $l32));
namespace\__storeF64($l9 + 312, $l13 + $l34);
$l33 = $l33 - $l14;
namespace\__storeF64($l9 + 304, $l33);
namespace\__storeF64($l9 + 296, $l13);
$l32 = $l35 - $l32;
namespace\__storeF64($l9 + 320, $l32);
F602::run(($l9 + 152) & 0xFFFFFFFF, ($l9 + 384) & 0xFFFFFFFF, ($l9 + 296) & 0xFFFFFFFF);
namespace\__storeI64($l9 + 408, (namespace\__loadI64($l9 + 176)));
namespace\__storeI64($l9 + 400, (namespace\__loadI64($l9 + 168)));
namespace\__storeI64($l9 + 392, (namespace\__loadI64($l9 + 160)));
namespace\__storeI64($l9 + 384, (namespace\__loadI64($l9 + 152)));
if ((($l28 !== 0))) { goto B135; }
$t43 = (namespace\__loadI328U($l1 + 106));
if ($t43 === 0) { goto B138; } elseif ($t43 === 1) { goto B135; } elseif ($t43 === 2) { goto B138; } else { goto B135; }
B138:
if ((((namespace\__loadI64($l27)) !== 0))) { goto B135; }
if (((((int)(($l13 > $l22))) === 0))) { goto B135; }
if (((((int)(($l13 < $l23))) === 0))) { goto B135; }
$l15 = 0;
$l34 = (F1240::run($l7, $l11, $l16));
if ((($l11 < 14))) { goto B153; }
$t50 = namespace\__loadI64($l7 + 32);
$l15 = (int)(namespace\__ltu64((((\is_int($v64 = $l11 + 4294967282) ? $v64 : namespace\__add64($l11, 4294967282))) & 4294967295), $t50));
B153:
$t51 = F84::run($l4, $l26);
F135::run(($l9 + 8) & 0xFFFFFFFF, $l15, $l34, $l14, $l32 - $t51);
$t52 = namespace\__loadF64($l9 + 8);
$l14 = $l33 - $t52;
$l32 = $l34 + $l14;
$t53 = F126::run($l4, $l26);
$l33 = $l13 + $t53;
if ((($l17 === 0))) { goto B166; }
$l32 = $l19 + $l32;
$l33 = $l20 + $l33;
$l14 = $l14 - $l21;
$l13 = $l13 - $l18;
B166:
namespace\__storeF64($l9 + 112, $l32);
namespace\__storeF64($l9 + 104, $l33);
namespace\__storeF64($l9 + 96, $l14);
namespace\__storeF64($l9 + 88, $l13);
F602::run(($l9 + 152) & 0xFFFFFFFF, ($l9 + 384) & 0xFFFFFFFF, ($l9 + 88) & 0xFFFFFFFF);
namespace\__storeI64($l9 + 408, (namespace\__loadI64($l9 + 176)));
namespace\__storeI64($l9 + 400, (namespace\__loadI64($l9 + 168)));
namespace\__storeI64($l9 + 392, (namespace\__loadI64($l9 + 160)));
namespace\__storeI64($l9 + 384, (namespace\__loadI64($l9 + 152)));
B135:
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
continue 1;
}
B85:
if ((($l8 >= 256))) { goto B30; }
$l11 = (namespace\__loadI32($l1 + 96));
if ((($l11 === 4294967295))) { goto B194; }
$t62 = namespace\__loadI64($l3 + 160);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t62 ^ \PHP_INT_MIN)))) { goto B29; }
$l11 = ((namespace\__loadI32($l3 + 152)) + ((($l11 * 88) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l11)) === 0))) { goto B202; }
$t67 = namespace\__loadF64($l11 + 16);
$t68 = namespace\__loadF64($l1 + 8);
$l13 = $t67 + $t68;
namespace\__storeF64($l9 + 272, $l13);
$t69 = namespace\__loadF64($l11 + 8);
$t70 = namespace\__loadF64($l1);
$l14 = $t69 + $t70;
namespace\__storeF64($l9 + 264, $l14);
$l32 = (namespace\__loadF64($l11 + 32)) + $l13;
namespace\__storeF64($l9 + 288, $l32);
$l33 = (namespace\__loadF64($l11 + 24)) + $l14;
namespace\__storeF64($l9 + 280, $l33);
if ((($l17 === 0))) { goto B222; }
namespace\__storeF64($l9 + 80, $l19 + $l32);
namespace\__storeF64($l9 + 72, $l20 + $l33);
namespace\__storeF64($l9 + 64, $l13 - $l21);
namespace\__storeF64($l9 + 56, $l14 - $l18);
F602::run(($l9 + 152) & 0xFFFFFFFF, ($l9 + 384) & 0xFFFFFFFF, ($l9 + 56) & 0xFFFFFFFF);
namespace\__storeI64($l9 + 408, (namespace\__loadI64($l9 + 176)));
namespace\__storeI64($l9 + 400, (namespace\__loadI64($l9 + 168)));
namespace\__storeI64($l9 + 392, (namespace\__loadI64($l9 + 160)));
namespace\__storeI64($l9 + 384, (namespace\__loadI64($l9 + 152)));
goto B202;
B222:
if ((((namespace\__loadI328U($l1 + 106)) === 5))) { goto B202; }
F602::run(($l9 + 152) & 0xFFFFFFFF, ($l9 + 384) & 0xFFFFFFFF, ($l9 + 264) & 0xFFFFFFFF);
namespace\__storeI64($l9 + 408, (namespace\__loadI64($l9 + 176)));
namespace\__storeI64($l9 + 400, (namespace\__loadI64($l9 + 168)));
namespace\__storeI64($l9 + 392, (namespace\__loadI64($l9 + 160)));
namespace\__storeI64($l9 + 384, (namespace\__loadI64($l9 + 152)));
B202:
if ((((namespace\__loadI328U($l11 + 40)) === 0))) { goto B194; }
$t86 = namespace\__loadF64($l11 + 56);
$t87 = namespace\__loadF64($l1 + 8);
$l13 = $t86 + $t87;
namespace\__storeF64($l9 + 32, $l13);
namespace\__storeF64($l9 + 48, (namespace\__loadF64($l11 + 72)) + $l13);
$t89 = namespace\__loadF64($l11 + 48);
$t90 = namespace\__loadF64($l1);
$l13 = $t89 + $t90;
namespace\__storeF64($l9 + 24, $l13);
namespace\__storeF64($l9 + 40, (namespace\__loadF64($l11 + 64)) + $l13);
F602::run(($l9 + 152) & 0xFFFFFFFF, ($l9 + 384) & 0xFFFFFFFF, ($l9 + 24) & 0xFFFFFFFF);
namespace\__storeI64($l9 + 408, (namespace\__loadI64($l9 + 176)));
namespace\__storeI64($l9 + 400, (namespace\__loadI64($l9 + 168)));
namespace\__storeI64($l9 + 392, (namespace\__loadI64($l9 + 160)));
namespace\__storeI64($l9 + 384, (namespace\__loadI64($l9 + 152)));
B194:
$l17 = 1;
if (($l24 & 65535)) { goto B279; }
$l17 = (F1491::run($l1));
B279:
$l29 = (namespace\__loadI64((($l1 + 40) & 0xFFFFFFFF)));
$l15 = ($l9 + 160) & 0xFFFFFFFF;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === 0))) { goto B30; }
$l27 = ((namespace\__loadI32($l1 + 32)) + $l11) & 0xFFFFFFFF;
F1396::run(($l9 + 224) & 0xFFFFFFFF, $l27, $l2, $l3, $l4, $l5, $l6, $l7, $l8);
F601::run(($l9 + 152) & 0xFFFFFFFF, $l1, $l27, ($l9 + 224) & 0xFFFFFFFF, $l17, $l12, $l10, $l3, $l5, $l6);
if ((((namespace\__loadI328U($l9 + 152)) !== 1))) { goto B297; }
namespace\__storeI64($l9 + 216, (namespace\__loadI64($l15 + 24)));
namespace\__storeI64($l9 + 208, (namespace\__loadI64($l15 + 16)));
namespace\__storeI64($l9 + 200, (namespace\__loadI64($l15 + 8)));
namespace\__storeI64($l9 + 192, (namespace\__loadI64($l15)));
F602::run(($l9 + 152) & 0xFFFFFFFF, ($l9 + 384) & 0xFFFFFFFF, ($l9 + 192) & 0xFFFFFFFF);
namespace\__storeI64($l9 + 408, (namespace\__loadI64($l9 + 176)));
namespace\__storeI64($l9 + 400, (namespace\__loadI64($l9 + 168)));
namespace\__storeI64($l9 + 392, (namespace\__loadI64($l9 + 160)));
namespace\__storeI64($l9 + 384, (namespace\__loadI64($l9 + 152)));
B297:
$l29 = (\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1));
$l11 = ($l11 + 112) & 0xFFFFFFFF;
continue 1;
}
B34:
namespace\f48(1398541706, 1);
namespace\__trap();
B33:
namespace\f48(1398541706, 16);
namespace\__trap();
B32:
namespace\f48(1398541706, 44);
namespace\__trap();
B31:
namespace\f48(1398541706, 44);
namespace\__trap();
B30:
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l9 + 408)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l9 + 400)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l9 + 392)));
namespace\__storeI64($l0, (namespace\__loadI64($l9 + 384)));
$__bloodpdfEngineG0 = ($l9 + 416) & 0xFFFFFFFF;
return;
B29:
namespace\f48(1398541706, 168);
namespace\__trap();
}
}
