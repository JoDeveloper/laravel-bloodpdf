<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1571 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l7 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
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
if ((($l2 === 0))) { goto B30; }
namespace\f73(($l7 + 64) & 0xFFFFFFFF, 0, 0, 0, 1, $l2, 0, 3328499021);
$l14 = (namespace\__loadI64($l7 + 80));
$l15 = (namespace\__loadI32($l7 + 64));
namespace\f73(($l7 + 40) & 0xFFFFFFFF, 0, 0, 0, 1, $l2, 0, 3328499021);
$l17 = (namespace\__loadI64($l7 + 56));
$l16 = (namespace\__loadI32($l7 + 40));
$l13 = ((namespace\f266($l2, 1, 3328499021)) & 0xFFFFFFFF);
$l18 = ((namespace\f266($l2, 8, 3328499021)) & 0xFFFFFFFF);
$l12 = ((namespace\f266($l2, 1, 3328499021)) & 0xFFFFFFFF);
$l19 = ((namespace\f266($l2, 8, 3328499021)) & 0xFFFFFFFF);
$l11 = ((namespace\f266($l2, 8, 3328499021)) & 0xFFFFFFFF);
$l20 = ((namespace\f266($l2, 8, 3328499021)) & 0xFFFFFFFF);
$l10 = ((namespace\f266($l2, 1, 3328499021)) & 0xFFFFFFFF);
$l21 = ((namespace\f266($l2, 1, 3328499021)) & 0xFFFFFFFF);
B30:
$l22 = $l5 & 255;
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l9))) { goto B70; }
F1582::run(($l7 + 88) & 0xFFFFFFFF, $l1);
$l24 = (namespace\__loadF64($l7 + 128));
$l25 = (namespace\__loadF64($l7 + 120));
$l26 = (namespace\__loadF64($l7 + 104));
$l27 = (namespace\__loadF64($l7 + 96));
$l28 = (namespace\__loadI328U($l7 + 136));
$l29 = (namespace\__loadI328U($l7 + 112));
$l30 = (namespace\__loadI328U($l7 + 88));
namespace\__storeI328((($l15 + $l23) & 0xFFFFFFFF), $l30);
namespace\__storeI328((($l16 + $l23) & 0xFFFFFFFF), $l29);
namespace\__storeI328((($l13 + $l23) & 0xFFFFFFFF), $l28);
if ((($l4 !== $l9))) { goto B91; }
namespace\f48(1664249510, 63);
namespace\__trap();
B91:
if ((((namespace\__loadI328U((($l3 + $l23) & 0xFFFFFFFF))) === 1))) { goto B64; }
F1584::run(($l7 + 24) & 0xFFFFFFFF, $l30, $l27, $l26, $l5, $l6);
$t24 = namespace\__loadF64($l7 + 32);
$l26 = (((namespace\__loadI64($l7 + 24)) === 0)) ? (0.0) : $t24;
namespace\__storeF64((($l11 + $l8) & 0xFFFFFFFF), $l26);
F1584::run(($l7 + 8) & 0xFFFFFFFF, $l29, $l25, $l24, $l5, $l6);
$l31 = (namespace\__loadI64($l7 + 16));
$l32 = (namespace\__loadI64($l7 + 8));
if (((($l28 & 1) === 0))) { goto B110; }
if (((((int)(($l32 === 0))) === 0))) { goto B113; }
$l24 = ($l22) ? $l25 : (1000000000.0);
goto B67;
B113:
$l24 = \unpack('e', \pack('q', $l31))[1];
goto B67;
B110:
if ((($l32 === 1))) { goto B68; }
$l28 = $l10;
if (((($l29 & 255) !== 4))) { goto B65; }
namespace\__storeI328((($l12 + $l23) & 0xFFFFFFFF), 1);
$l24 = 0.0;
if (((((int)(($l25 >= (0.0)))) === 0))) { goto B69; }
if ((($l25 == (0.0)))) { goto B69; }
$l29 = $l19;
$l24 = $l25;
$l28 = $l10;
goto B66;
B70:
namespace\__store24($l0 + 216, $l2, $l2, $l21);
namespace\__store24($l0 + 192, $l2, $l2, $l10);
namespace\__store24($l0 + 168, $l2, $l2, $l20);
namespace\__store24($l0 + 144, $l2, $l2, $l11);
namespace\__store24($l0 + 120, $l2, $l2, $l19);
namespace\__store24($l0 + 96, $l2, $l2, $l12);
namespace\__store24($l0 + 72, $l2, $l2, $l18);
namespace\__store24($l0 + 48, $l2, $l2, $l13);
namespace\__store24($l0 + 24, $l17, $l2, $l16);
namespace\__store24($l0, $l14, $l2, $l15);
$__bloodpdfEngineG0 = ($l7 + 144) & 0xFFFFFFFF;
return;
B69:
$l29 = $l19;
$l28 = $l10;
goto B66;
B68:
$l24 = \unpack('e', \pack('q', $l31))[1];
if ((($l26 > $l24))) { goto B185; }
if ((($l24 != $l24))) { goto B185; }
if ((($l26 != $l24))) { goto B191; }
$l24 = \unpack('e', \pack('q', ($l31 & (\unpack('q', \pack('e', $l26))[1]))))[1];
B191:
$l29 = $l20;
$l28 = $l21;
goto B66;
B185:
$l29 = $l20;
$l24 = $l26;
$l28 = $l21;
goto B66;
B67:
$l29 = $l18;
$l28 = $l10;
B66:
namespace\__storeF64((($l29 + $l8) & 0xFFFFFFFF), $l24);
B65:
namespace\__storeI328((($l28 + $l23) & 0xFFFFFFFF), 1);
B64:
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l1 = ($l1 + 64) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l23 = ($l23 + 1) & 0xFFFFFFFF;
continue 1;
}
}
}
