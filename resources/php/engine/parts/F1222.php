<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1222 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, $l36, $l37, $l38, $l39, $l40) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l41 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l41;
namespace\__zero24($l41 + 352);
namespace\__storeI64($l41 + 344, 0);
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B19; }
$l42 = 0;
$l43 = ($l3 + (((($l5 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l43 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l44 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l44 === 4294967295))) { goto B23; }
if (($addr = $l1 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l44 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B23; }
if (($addr = $l1 + 2424) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l42 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l44 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B23:
if (($addr = $l43 + 28) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 0))) { goto B39; }
namespace\__storeI64($l41 + 224, 0);
namespace\__storeF64($l41 + 216, $l31);
namespace\__storeF64($l41 + 208, $l35);
namespace\__storeF64($l41 + 200, $l34);
namespace\__storeI64($l41 + 144, 0);
namespace\__storeI64($l41 + 152, 0);
namespace\__storeI64($l41 + 160, 0);
F141::run($l0, 10, ($l41 + 200) & 0xFFFFFFFF, $l42, 0, 0, 0, ($l41 + 144) & 0xFFFFFFFF);
goto B14;
B39:
$l45 = ($l41 + 16) & 0xFFFFFFFF;
$l46 = 0;
F1173::run(($l41 + 344) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, 0, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l32, $l33, $l36, $l37, $l38, $l39, $l40);
$l24 = ((($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l9 : $l7;
if (($addr = $l41 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l32 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l41 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l41 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l26 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l41 + 348) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l29 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l41 + 344) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l36 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l30 = $l20 & 1;
$l40 = $l6;
$l3 = 0;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l26 === $l5))) { goto B77; }
$l39 = ($l36 + $l46) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l39 + 107) & 0xFFFFFFFF))) & 4)) { goto B82; }
if (($addr = $l43 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l5 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B90; }
if (($l30)) { goto B90; }
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B18; }
if (($addr = $l43) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t22 = namespace\__loadI6432U((((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l3) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
if ((($l5 !== $t22))) { goto B90; }
if ((((namespace\__loadI64((($l39 + 40) & 0xFFFFFFFF))) !== 0))) { goto B90; }
if ((((namespace\__loadI32((($l39 + 92) & 0xFFFFFFFF))) !== 4294967295))) { goto B90; }
if ((((namespace\__loadF64((($l39 + 24) & 0xFFFFFFFF))) != $l32))) { goto B90; }
if ((((namespace\__loadF64((($l39 + 8) & 0xFFFFFFFF))) != $l35))) { goto B90; }
$t32 = namespace\__loadF64($l39);
$t33 = namespace\__loadF64($l40);
if ((($t32 == $t33))) { goto B82; }
B90:
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B17; }
if (($addr = $l43) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1175::run($l1, $l2, $l39, ($t36 + $l3) & 0xFFFFFFFF, $l9, $l6, $l7, $l20, $l32, $l35);
B82:
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l46 = ($l46 + 112) & 0xFFFFFFFF;
$l40 = ($l40 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 28) & 0xFFFFFFFF;
continue 1;
}
B77:
namespace\__storeF64($l41 + 192, $l32);
namespace\__storeF64($l41 + 184, $l31);
namespace\__storeF64($l41 + 176, $l35);
namespace\__storeF64($l41 + 168, $l34);
namespace\__storeI64($l41 + 136, $l16);
namespace\__storeI64($l41 + 128, $l26);
namespace\__storeI32($l41 + 124, $l29);
namespace\__storeI32($l41 + 120, $l36);
F141::run(($l41 + 232) & 0xFFFFFFFF, 10, ($l41 + 168) & 0xFFFFFFFF, $l42, 0, 0, 0, ($l41 + 120) & 0xFFFFFFFF);
if (($addr = $l37) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B16; }
goto B15;
B19:
namespace\f48(826120960, 4);
namespace\__trap();
B18:
namespace\f48(826120960, 108);
namespace\__trap();
B17:
namespace\f48(826120960, 159);
namespace\__trap();
B16:
$l5 = (F143::run(($l41 + 232) & 0xFFFFFFFF, ($l1 + 4352) & 0xFFFFFFFF));
F1176::run($l45, ($l37 + 8) & 0xFFFFFFFF, $l38, $l6, $l7, $l8, $l9, $l20);
namespace\__storeI328($l41 + 8, 1);
if (($addr = $l1 + 4360) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (((($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B160; }
namespace\f48(826120960, 187);
namespace\__trap();
B160:
if (($addr = $l1 + 4352) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l46 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 4368) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B172; }
namespace\__store24($l41 + 376, 0, $l4, $l46);
namespace\f144(($l41 + 376) & 0xFFFFFFFF, $l4, $l4, 1652241921);
$l46 = (namespace\__loadI32($l41 + 376));
$l4 = (namespace\__loadI64($l41 + 384));
namespace\__store24($l1 + 4352, (namespace\__loadI64($l41 + 392)), $l4, $l46);
B172:
$l46 = ($l46 + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
if (($addr = $l46) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B192; }
F791::run($l46);
B192:
namespace\__copy($__bloodpdfEngineM, $l46, ($l41 + 8) & 0xFFFFFFFF, 112);
B15:
if ((($l44 === 4294967295))) { goto B202; }
F905::run($l1, ($l41 + 232) & 0xFFFFFFFF, $l44, $l33);
F999::run($l1, $l2, ($l41 + 232) & 0xFFFFFFFF);
B202:
namespace\__copy($__bloodpdfEngineM, $l0, ($l41 + 232) & 0xFFFFFFFF, 112);
B14:
$__bloodpdfEngineG0 = ($l41 + 400) & 0xFFFFFFFF;
}
}
