<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2015 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\f65(($l4 + 80) & 0xFFFFFFFF, $l1);
$l5 = (namespace\__loadI64($l4 + 96));
namespace\__storeI64($l4 + 144, $l5);
namespace\__storeI64($l4 + 136, (namespace\__loadI64($l4 + 88)));
namespace\__storeI64($l4 + 128, (namespace\__loadI64($l4 + 80)));
F284::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 128) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l4 + 72));
$l7 = (namespace\__loadI64($l4 + 64));
$l8 = (namespace\__loadI32($l4 + 60));
$l9 = (namespace\__loadI32($l4 + 56));
if ((($l5 < 1))) { goto B27; }
namespace\f64(($l4 + 128) & 0xFFFFFFFF);
B27:
namespace\__storeI64($l4 + 200, $l6);
namespace\__storeI64($l4 + 192, $l7);
namespace\__storeI32($l4 + 188, $l8);
namespace\__storeI32($l4 + 184, $l9);
if (((($l2 & 1) === 0))) { goto B43; }
if (((((namespace\f923(($l4 + 184) & 0xFFFFFFFF, 1247528)) & 1) === 0))) { goto B42; }
$l6 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $l7;
$l7 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if (((($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B36; }
namespace\f67(($l4 + 32) & 0xFFFFFFFF, ($l4 + 184) & 0xFFFFFFFF, 0, $l7);
$l6 = (namespace\__loadI64($l4 + 48));
namespace\__storeI64($l4 + 120, $l6);
namespace\__storeI64($l4 + 112, (namespace\__loadI64($l4 + 40)));
namespace\__storeI64($l4 + 104, (namespace\__loadI64($l4 + 32)));
F925::run(($l4 + 16) & 0xFFFFFFFF, ($l4 + 104) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 16));
if ((($l6 < 1))) { goto B66; }
namespace\f64(($l4 + 104) & 0xFFFFFFFF);
B66:
if ((($l7 !== 1))) { goto B42; }
$l10 = \unpack('e', \pack('q', $l5))[1];
if ((((namespace\__loadI64($l4 + 200)) < 1))) { goto B74; }
namespace\f64(($l4 + 184) & 0xFFFFFFFF);
B74:
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, namespace\__fdiv($l10, (100.0)));
goto B38;
B43:
if ((($l6 < 1))) { goto B84; }
namespace\f64(($l4 + 184) & 0xFFFFFFFF);
B84:
F927::run(($l4 + 152) & 0xFFFFFFFF, $l1, $l3);
if ((((namespace\__loadI328U($l4 + 152)) !== 1))) { goto B41; }
$l1 = 0;
$t25 = (namespace\__loadI328U($l4 + 176));
if ($t25 === 0) { goto B37; } elseif ($t25 === 1) { goto B39; } elseif ($t25 === 2) { goto B39; } elseif ($t25 === 3) { goto B39; } elseif ($t25 === 4) { goto B37; } else { goto B39; }
B42:
F922::run($l4, ($l4 + 184) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4)) !== 1))) { goto B99; }
$l10 = (namespace\__loadF64($l4 + 8));
if ((((namespace\__loadI64($l4 + 200)) < 1))) { goto B105; }
namespace\f64(($l4 + 184) & 0xFFFFFFFF);
B105:
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, namespace\__fdiv($l10, (360.0)));
goto B38;
B99:
$l1 = 0;
$l6 = (namespace\__loadI64($l4 + 200));
$t32 = namespace\__loadI64($l4 + 192);
$l2 = (int)(($l6 < -6917529027641081856));
if ((((($l2) ? (((($l6 >> 56) & 255)) & 31) : $t32) !== 1))) { goto B116; }
$t34 = namespace\__loadI32($l4 + 184);
$l1 = (int)(((namespace\__loadI328U((($l2) ? (($l4 + 184) & 0xFFFFFFFF) : $t34))) === 48));
B116:
if ((($l6 < 1))) { goto B127; }
namespace\f64(($l4 + 184) & 0xFFFFFFFF);
B127:
if (($l1)) { goto B40; }
B41:
$l1 = 0;
goto B37;
B40:
$l1 = ($l0 + 8) & 0xFFFFFFFF;
namespace\__storeI64($l1 + 8, 0);
namespace\__storeI64($l1, 0);
goto B38;
B39:
$l10 = (namespace\__loadF64($l4 + 168));
namespace\__storeF64($l0 + 16, (namespace\__loadF64($l4 + 160)));
namespace\__storeF64($l0 + 8, namespace\__fdiv($l10, (100.0)));
B38:
$l1 = 1;
B37:
namespace\__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 208) & 0xFFFFFFFF;
return;
B36:
namespace\f45(1825100748, 18);
namespace\__trap();
}
}
