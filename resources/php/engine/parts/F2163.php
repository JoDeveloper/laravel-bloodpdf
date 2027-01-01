<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2163 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\f65(($l4 + 64) & 0xFFFFFFFF, $l1);
$l5 = (namespace\__loadI64($l4 + 80));
namespace\__storeI64($l4 + 184, $l5);
namespace\__storeI64($l4 + 176, (namespace\__loadI64($l4 + 72)));
namespace\__storeI64($l4 + 168, (namespace\__loadI64($l4 + 64)));
F670::run(($l4 + 40) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l4 + 56));
namespace\__storeI64($l4 + 160, $l6);
$l7 = (namespace\__loadI64($l4 + 48));
namespace\__storeI64($l4 + 152, $l7);
namespace\__storeI32($l4 + 148, (namespace\__loadI32($l4 + 44)));
$l1 = (namespace\__loadI32($l4 + 40));
namespace\__storeI32($l4 + 144, $l1);
$l8 = (int)(($l6 < -6917529027641081856));
$l1 = ($l8) ? (($l4 + 144) & 0xFFFFFFFF) : $l1;
$l7 = ($l8) ? (((($l6 >> 56) & 255)) & 31) : $l7;
if ((($l7 === 11))) { goto B35; }
if ((($l7 !== 4))) { goto B34; }
if ((((namespace\__loadI32($l1)) !== 1869903201))) { goto B34; }
if ((($l6 < 1))) { goto B44; }
namespace\f64(($l4 + 144) & 0xFFFFFFFF);
B44:
if ((($l5 < 1))) { goto B49; }
namespace\f64(($l4 + 168) & 0xFFFFFFFF);
B49:
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI328($l0 + 8, 0);
namespace\__storeI64($l0 + 24, 0);
goto B33;
B35:
if (((namespace\f21($l1, 1051169, 11)))) { goto B59; }
if ((($l6 < 1))) { goto B63; }
namespace\f64(($l4 + 144) & 0xFFFFFFFF);
B63:
if ((($l5 < 1))) { goto B68; }
namespace\f64(($l4 + 168) & 0xFFFFFFFF);
B68:
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI328($l0 + 8, 5);
namespace\__storeI64($l0 + 24, 0);
goto B33;
B59:
if (((namespace\f21($l1, 1051145, 11)))) { goto B34; }
if ((($l6 < 1))) { goto B81; }
namespace\f64(($l4 + 144) & 0xFFFFFFFF);
B81:
if ((($l5 < 1))) { goto B86; }
namespace\f64(($l4 + 168) & 0xFFFFFFFF);
B86:
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI328($l0 + 8, 6);
namespace\__storeI64($l0 + 24, 0);
goto B33;
B34:
if (((($l3 & 1) === 0))) { goto B100; }
if (((((namespace\f887(($l4 + 144) & 0xFFFFFFFF, 1231056)) & 1) === 0))) { goto B98; }
if ((($l5 < 1))) { goto B106; }
namespace\f64(($l4 + 168) & 0xFFFFFFFF);
B106:
$l5 = (\is_int($v64 = $l7 + -2) ? $v64 : namespace\__add64($l7, -2));
if (((($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B99; }
namespace\f67(($l4 + 16) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF, 0, $l5);
$l7 = (namespace\__loadI64($l4 + 32));
namespace\__storeI64($l4 + 104, $l7);
namespace\__storeI64($l4 + 96, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l4 + 88, (namespace\__loadI64($l4 + 16)));
if ((($l6 < 1))) { goto B122; }
namespace\f64(($l4 + 144) & 0xFFFFFFFF);
B122:
F889::run($l4, ($l4 + 88) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l4 + 8));
$l5 = (namespace\__loadI64($l4));
if ((($l7 < 1))) { goto B132; }
namespace\f64(($l4 + 88) & 0xFFFFFFFF);
B132:
$l2 = 0;
if ((($l5 !== 1))) { goto B32; }
if (((((int)(((\unpack('e', \pack('q', $l6))[1]) >= (0.0)))) === 0))) { goto B32; }
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI64($l0 + 16, $l6);
namespace\__storeI328($l0 + 8, 4);
goto B33;
B100:
if ((($l6 < 1))) { goto B96; }
goto B97;
B99:
namespace\f45(418918927, 53);
namespace\__trap();
B98:
if ((($l6 < 1))) { goto B96; }
B97:
namespace\f64(($l4 + 144) & 0xFFFFFFFF);
B96:
$t37 = namespace\__loadF64($l2);
$t38 = namespace\__loadF64($l2 + 8);
$t39 = namespace\__loadF64($l2 + 16);
$t40 = namespace\__loadF64($l2 + 24);
$t41 = namespace\__loadF64($l2 + 40);
$t42 = namespace\__loadF64($l2 + 64);
$t43 = namespace\__loadF64($l2 + 72);
$t44 = namespace\__loadF64($l2 + 80);
$t45 = namespace\__loadF64($l2 + 88);
F1235::run(($l4 + 112) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF, $t37, $t38, $t39, $t40, $t41, $t42, $t43, $t44, $t45, 0.0, 0.0);
if ((($l5 < 1))) { goto B169; }
namespace\f64(($l4 + 168) & 0xFFFFFFFF);
B169:
$l2 = 0;
if ((((namespace\__loadI328U($l4 + 112)) !== 1))) { goto B32; }
$l9 = (namespace\__loadF64($l4 + 128));
$l10 = (namespace\__loadF64($l4 + 120));
$l8 = (namespace\__loadI328U($l4 + 136));
$l1 = $l8 & 255;
if ((($l1 !== 1))) { goto B182; }
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B182; }
namespace\__storeI64($l0 + 24, 0);
namespace\__storeF64($l0 + 16, $l10);
$l2 = 1;
namespace\__storeI328($l0 + 8, 1);
goto B32;
B182:
if ((($l1 !== 2))) { goto B196; }
if (((((int)(($l9 >= (0.0)))) === 0))) { goto B196; }
namespace\__storeI64($l0 + 24, 0);
namespace\__storeF64($l0 + 16, $l9);
namespace\__storeI328($l0 + 8, 2);
goto B33;
B196:
if (((($l8 & 255) !== 3))) { goto B32; }
namespace\__storeF64($l0 + 24, $l9);
namespace\__storeF64($l0 + 16, $l10);
namespace\__storeI328($l0 + 8, 3);
B33:
$l2 = 1;
B32:
namespace\__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l4 + 192) & 0xFFFFFFFF;
}
}
