<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1292 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 800) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\__zero24($l6 + 776);
$l7 = $l3 + (-0.01);
$l8 = $l3 + (0.01);
$l9 = ($l0 + 1752) & 0xFFFFFFFF;
$l10 = ($l6 + 80) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l2 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B48; }
$t2 = namespace\__loadI32($l2);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
namespace\__copy($__bloodpdfEngineM, ($l6 + 24) & 0xFFFFFFFF, ($t2 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, 104);
F331::run(($l6 + 24) & 0xFFFFFFFF);
namespace\__storeI64($l6 + 744, (namespace\__loadI64($l10)));
namespace\__storeI64($l6 + 752, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l6 + 760, (namespace\__loadI64($l10 + 16)));
namespace\__storeI32($l6 + 768, (namespace\__loadI32($l10 + 24)));
$l12 = (namespace\__loadF64($l6 + 48));
$l13 = (namespace\__loadF64($l6 + 40));
$l14 = (namespace\__loadF64($l6 + 32));
$l15 = (namespace\__loadI32($l6 + 116));
$l16 = (namespace\__loadI32($l6 + 112));
$l17 = (namespace\__loadI328U($l6 + 127));
$l18 = (namespace\__loadI328U($l6 + 126));
$l19 = (namespace\__loadI64($l6 + 72));
$l20 = (namespace\__loadI64($l6 + 64));
$l21 = (namespace\__loadI32($l6 + 60));
$l22 = (namespace\__loadI32($l6 + 56));
$l23 = (namespace\__loadF64($l6 + 24));
$l24 = (namespace\__loadI32($l6 + 108));
$l25 = (namespace\__loadI32($l6 + 120));
$l26 = (namespace\__loadI3216U($l6 + 124));
if ((($l26 === 0))) { goto B47; }
$t23 = namespace\__loadI64($l0 + 264);
if ((!(($l24 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN)))) { goto B45; }
$l27 = $l26;
namespace\__storeI64($l6 + 720, 0);
namespace\__storeI64($l6 + 728, 0);
namespace\__storeI64($l6 + 736, 0);
$l26 = ((($l25 + $l26) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l28 = (\is_int($v64 = $l25 + -1) ? $v64 : namespace\__add64($l25, -1));
$l29 = (namespace\__loadI328U((((((namespace\__loadI32($l0 + 256)) + ((($l24 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3103) & 0xFFFFFFFF)));
$l25 = (namespace\__loadI328U($l4));
$l30 = (namespace\__loadF64($l5));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l31 = (int)(($l27 === 0));
if (($l31)) { goto B111; }
F1218::run(($l6 + 24) & 0xFFFFFFFF, $l9, (\is_int($v64 = $l28 + $l27) ? $v64 : namespace\__add64($l28, $l27)));
namespace\__copy($__bloodpdfEngineM, ($l6 + 408) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF, 312);
$l32 = (namespace\__loadF64($l6 + 624));
$t31 = namespace\__loadF64($l6 + 664);
$l33 = $l32 + $t31;
if ((((((int)(($l33 <= $l8))) & $l25) !== 1))) { goto B119; }
F126::run(($l6 + 408) & 0xFFFFFFFF);
goto B111;
B119:
if (((((int)(($l32 >= $l7))) === 0))) { goto B129; }
namespace\f134(($l6 + 720) & 0xFFFFFFFF, $l26);
namespace\__storeI328($l4, 1);
$l32 = (namespace\__loadF64($l6 + 624));
F126::run(($l6 + 408) & 0xFFFFFFFF);
if ((($l30 < $l32))) { goto B137; }
if ((($l32 != $l32))) { goto B137; }
if ((($l30 == $l32))) { goto B142; }
$l30 = $l32;
goto B137;
B142:
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l32))[1]) | (\unpack('q', \pack('e', $l30))[1]))))[1];
B137:
namespace\__storeF64($l5, $l30);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l26 = ($l26 + 4294967295) & 0xFFFFFFFF;
$l25 = 1;
continue 1;
B129:
break;
}
$l32 = $l33 - $l3;
if (((((int)(($l32 >= (0.0)))) === 0))) { goto B159; }
if ((($l32 != (0.0)))) { goto B158; }
B159:
$l32 = 0.0;
B158:
F1290::run(($l6 + 384) & 0xFFFFFFFF, $l0, $l1, ($l6 + 408) & 0xFFFFFFFF, $l32, $l29, 1);
F126::run(($l6 + 408) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l6 + 384)) !== 1))) { goto B111; }
$l32 = (namespace\__loadF64($l6 + 400));
$t43 = namespace\__loadI32($l6 + 392);
namespace\f134(($l6 + 720) & 0xFFFFFFFF, $t43);
namespace\__storeI328($l4, 1);
if ((($l30 < $l32))) { goto B178; }
if ((($l32 != $l32))) { goto B178; }
if ((($l30 == $l32))) { goto B183; }
$l30 = $l32;
goto B178;
B183:
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l32))[1]) | (\unpack('q', \pack('e', $l30))[1]))))[1];
B178:
namespace\__storeF64($l5, $l30);
B111:
$l28 = (namespace\__loadI64($l6 + 728));
if ((($l28 === 0))) { goto B195; }
$l29 = (namespace\__loadI32($l6 + 720));
$l26 = ((($l29 + (((($l28 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l25 = (namespace\__loadI32($l0 + 1968));
$l27 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B194; }
$t52 = namespace\__loadI6432U($l26);
$t53 = F1156::run($l9, $t52);
$l26 = ($l26 + 4294967292) & 0xFFFFFFFF;
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
continue 1;
}
B195:
if ((((namespace\__loadI64($l6 + 736)) === 0))) { goto B217; }
namespace\f85((namespace\__loadI6432U($l6 + 720)));
B217:
namespace\f154($l22, $l20, $l19);
goto B193;
B194:
if ((((namespace\__loadI64($l6 + 736)) === 0))) { goto B227; }
namespace\f85($l29);
B227:
namespace\__storeI64($l10, (namespace\__loadI64($l6 + 744)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l6 + 752)));
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l6 + 760)));
namespace\__storeI32($l10 + 24, (namespace\__loadI32($l6 + 768)));
namespace\__storeF64($l6 + 32, $l14);
namespace\__storeI328($l6 + 126, $l18);
namespace\__storeI32($l6 + 112, $l16);
namespace\__storeI64($l6 + 72, $l19);
namespace\__storeI64($l6 + 64, $l20);
namespace\__storeI32($l6 + 60, $l21);
namespace\__storeI32($l6 + 56, $l22);
namespace\__storeF64($l6 + 24, $l23);
namespace\__storeI6416($l6 + 124, $l28);
namespace\__storeI32($l6 + 120, $l25);
namespace\__storeI32($l6 + 108, $l24);
namespace\__storeF64($l6 + 40, $l13);
namespace\__storeI328($l6 + 127, $l17);
namespace\__storeI32($l6 + 116, $l15);
namespace\__storeF64($l6 + 48, $l12);
namespace\__storeI64($l6 + 744, 0);
namespace\__storeI32($l6 + 768, 0);
namespace\__storeI64($l6 + 760, 0);
namespace\__storeI64($l6 + 752, 0);
namespace\f114(($l6 + 776) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
B193:
if (($l31)) { continue 1; }
B48:
$l27 = 0;
$l26 = 0;
$l11 = 0;
$l28 = (namespace\__loadI64($l6 + 784));
if ((($l28 === 0))) { goto B268; }
namespace\f78($l6, 0, 0, 0, 104, $l28, 0, 1546488243);
$l26 = (namespace\__loadI32($l6));
$l11 = (namespace\__loadI64($l6 + 16));
$l27 = $l28;
B268:
namespace\__store24($l6 + 336, $l11, 0, $l26);
$l9 = (namespace\__loadI32($l6 + 776));
$l26 = ((((namespace\__mul32((($l28 & 0xFFFFFFFF)), 104)) + $l9) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B46; }
namespace\__copy($__bloodpdfEngineM, ($l6 + 24) & 0xFFFFFFFF, $l26, 104);
$l26 = ($l26 + 4294967192) & 0xFFFFFFFF;
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
F331::run(($l6 + 24) & 0xFFFFFFFF);
namespace\f114(($l6 + 336) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
continue 1;
}
B47:
if ((($l20 === 0))) { goto B299; }
namespace\__storeI64($l6 + 376, $l19);
namespace\__storeI64($l6 + 368, $l20);
namespace\__storeI32($l6 + 364, $l21);
namespace\__storeI32($l6 + 360, $l22);
F1292::run($l0, $l1, ($l6 + 360) & 0xFFFFFFFF, $l3, $l4, $l5);
namespace\f154(0, 0, 0);
$l27 = (namespace\__loadI64($l6 + 376));
$l26 = (namespace\__loadI32($l6 + 360));
$l28 = (namespace\__loadI64($l6 + 368));
if ((($l28 === 0))) { goto B312; }
$l31 = (namespace\__loadI32($l6 + 364));
namespace\__storeI64($l10, (namespace\__loadI64($l6 + 744)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l6 + 752)));
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l6 + 760)));
namespace\__storeI32($l10 + 24, (namespace\__loadI32($l6 + 768)));
namespace\__storeF64($l6 + 40, $l13);
namespace\__storeF64($l6 + 32, $l14);
namespace\__storeI328($l6 + 127, $l17);
namespace\__storeI328($l6 + 126, $l18);
namespace\__storeI32($l6 + 116, $l15);
namespace\__storeI32($l6 + 112, $l16);
namespace\__storeI64($l6 + 72, $l27);
namespace\__storeI64($l6 + 64, $l28);
namespace\__storeI32($l6 + 60, $l31);
namespace\__storeI32($l6 + 56, $l26);
namespace\__storeF64($l6 + 24, $l23);
namespace\__storeI3216($l6 + 124, 0);
namespace\__storeI32($l6 + 120, $l25);
namespace\__storeI32($l6 + 108, $l24);
namespace\__storeF64($l6 + 48, $l12);
namespace\__storeI64($l6 + 744, 0);
namespace\__storeI32($l6 + 768, 0);
namespace\__storeI64($l6 + 760, 0);
namespace\__storeI64($l6 + 752, 0);
namespace\f114(($l6 + 776) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
continue 1;
B312:
namespace\f154($l26, 0, $l27);
continue 1;
B299:
if (((((int)(($l23 >= $l7))) === 0))) { goto B352; }
namespace\__storeI328($l4, 1);
$l32 = (namespace\__loadF64($l5));
if ((($l32 < $l23))) { goto B44; }
if ((($l23 != $l23))) { goto B44; }
$l30 = $l23;
if ((($l32 != $l23))) { goto B43; }
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l23))[1]) | (\unpack('q', \pack('e', $l32))[1]))))[1];
goto B43;
B352:
namespace\f154($l22, 0, $l19);
continue 1;
B46:
$t85 = namespace\__loadI64($l6 + 792);
namespace\f154($l9, $l28, $t85);
$t86 = namespace\__loadI32($l2);
$t87 = namespace\__loadI64($l2 + 8);
$t88 = namespace\__loadI64($l2 + 16);
namespace\f154($t86, $t87, $t88);
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l6 + 352)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l6 + 344)));
namespace\__storeI64($l2, (namespace\__loadI64($l6 + 336)));
$__bloodpdfEngineG0 = ($l6 + 800) & 0xFFFFFFFF;
return;
B45:
namespace\f48(773244121, 31);
namespace\__trap();
B44:
$l30 = $l32;
B43:
namespace\__storeF64($l5, $l30);
namespace\__storeI64($l10, (namespace\__loadI64($l6 + 744)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l6 + 752)));
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l6 + 760)));
namespace\__storeI32($l10 + 24, (namespace\__loadI32($l6 + 768)));
namespace\__storeF64($l6 + 48, $l12);
namespace\__storeF64($l6 + 40, $l13);
namespace\__storeF64($l6 + 32, $l14);
namespace\__storeI328($l6 + 127, $l17);
namespace\__storeI328($l6 + 126, $l18);
namespace\__storeI32($l6 + 116, $l15);
namespace\__storeI32($l6 + 112, $l16);
namespace\__storeI64($l6 + 72, $l19);
namespace\__storeI64($l6 + 64, 0);
namespace\__storeI32($l6 + 60, $l21);
namespace\__storeI32($l6 + 56, $l22);
namespace\__storeF64($l6 + 24, $l23);
namespace\__storeI3216($l6 + 124, 0);
namespace\__storeI32($l6 + 120, $l25);
namespace\__storeI32($l6 + 108, $l24);
namespace\__storeI64($l6 + 744, 0);
namespace\__storeI32($l6 + 768, 0);
namespace\__storeI64($l6 + 760, 0);
namespace\__storeI64($l6 + 752, 0);
namespace\f114(($l6 + 776) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
continue 1;
}
}
}
