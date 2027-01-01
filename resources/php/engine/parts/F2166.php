<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2166 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\f704(($l5 + 40) & 0xFFFFFFFF, $l1);
$l6 = (namespace\__loadI64($l5 + 56));
$l1 = (namespace\__loadI32($l5 + 40));
$l7 = (namespace\__loadI64($l5 + 48));
if ((!namespace\__ltu64(((\is_int($v64 = $l7 + -3) ? $v64 : namespace\__add64($l7, -3))), -2))) { goto B19; }
namespace\f344($l1, $l7, $l6);
goto B18;
B19:
$l8 = (namespace\f887($l1, 1246584));
if ((($l7 !== 2))) { goto B34; }
$l9 = ($l1 + (namespace\__mul32((($l8 ^ 4294967295) & 1), 24))) & 0xFFFFFFFF;
if (((namespace\f887($l9, 1246584)) & 1)) { goto B37; }
namespace\f344($l1, 2, $l6);
goto B18;
B37:
$l10 = (namespace\__loadI64($l9 + 16));
$t9 = namespace\__loadI64($l9 + 8);
$l10 = (($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $t9;
$l11 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
if (((($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B31; }
namespace\f67(($l5 + 16) & 0xFFFFFFFF, $l9, 0, $l11);
$l10 = (namespace\__loadI64($l5 + 32));
namespace\__storeI64($l5 + 80, $l10);
namespace\__storeI64($l5 + 72, (namespace\__loadI64($l5 + 24)));
namespace\__storeI64($l5 + 64, (namespace\__loadI64($l5 + 16)));
F889::run($l5, ($l5 + 64) & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l5 + 8));
$l11 = (namespace\__loadI64($l5));
if ((($l10 < 1))) { goto B65; }
namespace\f64(($l5 + 64) & 0xFFFFFFFF);
B65:
if ((($l11 !== 1))) { goto B70; }
$l13 = \unpack('e', \pack('q', $l12))[1];
if ((($l13 < (0.0)))) { goto B32; }
if ((($l13 > (100.0)))) { goto B32; }
$l13 = namespace\__fdiv($l13, (100.0));
goto B33;
B70:
namespace\f344($l1, 2, $l6);
goto B18;
B34:
$l13 = -1.0;
if (($l8 & 1)) { goto B29; }
B33:
if ((!namespace\__ltu64(($l8 & 1), $l7))) { goto B30; }
$l9 = 1;
F2167::run(($l5 + 128) & 0xFFFFFFFF, ($l1 + (namespace\__mul32(($l8 & 1), 24))) & 0xFFFFFFFF, $l2, $l3, $l4);
namespace\f344($l1, $l7, $l6);
if ((((namespace\__loadI328U($l5 + 128)) !== 1))) { goto B18; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 88) & 0xFFFFFFFF, ($l5 + 136) & 0xFFFFFFFF, 40);
namespace\__copy($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, ($l5 + 88) & 0xFFFFFFFF, 40);
namespace\__storeF64($l0 + 48, $l13);
goto B17;
B32:
namespace\f344($l1, 2, $l6);
goto B18;
B31:
namespace\f45(340640127, 52);
namespace\__trap();
B30:
namespace\f48(340640127, 86);
namespace\__trap();
B29:
namespace\f344($l1, 1, $l6);
B18:
$l9 = 0;
B17:
namespace\__storeI328($l0, $l9);
$__bloodpdfEngineG0 = ($l5 + 176) & 0xFFFFFFFF;
}
}
