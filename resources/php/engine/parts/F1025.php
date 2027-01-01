<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1025 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\f65(($l3 + 88) & 0xFFFFFFFF, $l1);
$l4 = (namespace\__loadI64($l3 + 104));
namespace\__storeI64($l3 + 152, $l4);
namespace\__storeI64($l3 + 144, (namespace\__loadI64($l3 + 96)));
namespace\__storeI64($l3 + 136, (namespace\__loadI64($l3 + 88)));
F884::run(($l3 + 64) & 0xFFFFFFFF, ($l3 + 136) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 80));
$l6 = (namespace\__loadI64($l3 + 72));
$l7 = (namespace\__loadI32($l3 + 68));
$l8 = (namespace\__loadI32($l3 + 64));
if ((($l4 < 1))) { goto B30; }
namespace\f64(($l3 + 136) & 0xFFFFFFFF);
B30:
namespace\__storeI64($l3 + 232, $l5);
namespace\__storeI64($l3 + 224, $l6);
namespace\__storeI32($l3 + 220, $l7);
namespace\__storeI32($l3 + 216, $l8);
$t9 = (namespace\f63(1228096, ($l3 + 216) & 0xFFFFFFFF));
if ($t9 === 0) { goto B50; } elseif ($t9 === 1) { goto B49; } elseif ($t9 === 2) { goto B48; } elseif ($t9 === 3) { goto B47; } elseif ($t9 === 4) { goto B46; } elseif ($t9 === 5) { goto B45; } elseif ($t9 === 6) { goto B44; } elseif ($t9 === 7) { goto B43; } elseif ($t9 === 8) { goto B42; } elseif ($t9 === 9) { goto B41; } else { goto B40; }
B50:
$l4 = 1;
$l6 = 4619285842798575616;
if ((($l5 < 1))) { goto B39; }
namespace\f64(($l3 + 216) & 0xFFFFFFFF);
goto B39;
B49:
$l4 = 1;
$l6 = 4620130267728707584;
if ((($l5 < 1))) { goto B39; }
namespace\f64(($l3 + 216) & 0xFFFFFFFF);
goto B39;
B48:
$l4 = 1;
if ((($l5 < 1))) { goto B70; }
namespace\f64(($l3 + 216) & 0xFFFFFFFF);
B70:
$l6 = ((namespace\__loadI328U($l2 + 96))) ? 4621256167635550208 : 4621678380100616192;
goto B39;
B47:
$l4 = 1;
if ((($l5 < 1))) { goto B80; }
namespace\f64(($l3 + 216) & 0xFFFFFFFF);
B80:
$l6 = ((namespace\__loadI328U($l2 + 96))) ? 4621678380100616192 : 4622945017495814144;
goto B39;
B46:
$l4 = 1;
if ((($l5 < 1))) { goto B90; }
namespace\f64(($l3 + 216) & 0xFFFFFFFF);
B90:
$l6 = ((namespace\__loadI328U($l2 + 96))) ? 4622945017495814144 : 4623789442425946112;
goto B39;
B45:
$l4 = 1;
if ((($l5 < 1))) { goto B100; }
namespace\f64(($l3 + 216) & 0xFFFFFFFF);
B100:
$l6 = ((namespace\__loadI328U($l2 + 96))) ? 4624633867356078080 : 4625759767262920704;
goto B39;
B44:
$l4 = 1;
if ((($l5 < 1))) { goto B110; }
namespace\f64(($l3 + 216) & 0xFFFFFFFF);
B110:
$l6 = ((namespace\__loadI328U($l2 + 96))) ? 4626181979727986688 : 4627448617123184640;
goto B39;
B43:
$l4 = 1;
if ((($l5 < 1))) { goto B120; }
namespace\f64(($l3 + 216) & 0xFFFFFFFF);
B120:
$l6 = ((namespace\__loadI328U($l2 + 96))) ? 4628926360750915584 : 4630263366890291200;
goto B39;
B42:
$l4 = 1;
if ((($l5 < 1))) { goto B130; }
namespace\f64(($l3 + 216) & 0xFFFFFFFF);
B130:
$t25 = namespace\__loadF64($l2 + 32);
$l6 = \unpack('q', \pack('e', ($t25 * (1.2))))[1];
goto B39;
B41:
$l4 = 1;
if ((($l5 < 1))) { goto B140; }
namespace\f64(($l3 + 216) & 0xFFFFFFFF);
B140:
$t27 = namespace\__loadF64($l2 + 32);
$l6 = \unpack('q', \pack('e', (namespace\__fdiv($t27, (1.2)))))[1];
goto B39;
B40:
if (((((namespace\f885(($l3 + 216) & 0xFFFFFFFF, 1228072)) & 1) === 0))) { goto B153; }
if (((namespace\f885(($l3 + 216) & 0xFFFFFFFF, 1228120)) & 1)) { goto B151; }
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l6;
$l4 = (\is_int($v64 = $l6 + -2) ? $v64 : namespace\__add64($l6, -2));
if (((($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B152; }
namespace\f67(($l3 + 40) & 0xFFFFFFFF, ($l3 + 216) & 0xFFFFFFFF, 0, $l4);
$l6 = (namespace\__loadI64($l3 + 56));
namespace\__storeI64($l3 + 128, $l6);
namespace\__storeI64($l3 + 120, (namespace\__loadI64($l3 + 48)));
namespace\__storeI64($l3 + 112, (namespace\__loadI64($l3 + 40)));
if ((($l5 < 1))) { goto B172; }
namespace\f64(($l3 + 216) & 0xFFFFFFFF);
B172:
namespace\f65(($l3 + 16) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 32));
namespace\__storeI64($l3 + 208, $l5);
namespace\__storeI64($l3 + 200, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l3 + 192, (namespace\__loadI64($l3 + 16)));
if ((($l6 < 1))) { goto B185; }
namespace\f64(($l3 + 112) & 0xFFFFFFFF);
B185:
F887::run($l3, ($l3 + 192) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l3 + 8));
$l6 = (namespace\__loadI64($l3));
if ((($l5 < 1))) { goto B195; }
namespace\f64(($l3 + 192) & 0xFFFFFFFF);
B195:
if ((($l6 !== 1))) { goto B149; }
$l6 = 0;
$l4 = 1;
$l10 = \unpack('e', \pack('q', $l9))[1];
if ((($l10 <= (0.0)))) { goto B39; }
$t46 = namespace\__loadF64($l2 + 32);
$l6 = \unpack('q', \pack('e', (((namespace\__f32((namespace\__f32($l10)) * (namespace\__f32(($t46 * (1.3333333333333333))))))) * (0.75))))[1];
goto B39;
B153:
if ((($l5 < 1))) { goto B149; }
goto B150;
B152:
namespace\f45(1229008210, 84);
namespace\__trap();
B151:
if ((($l5 < 1))) { goto B149; }
B150:
namespace\f64(($l3 + 216) & 0xFFFFFFFF);
B149:
$l10 = (namespace\__loadF64($l2 + 32));
$t50 = namespace\__loadF64($l2 + 8);
$t51 = namespace\__loadF64($l2 + 16);
$t52 = namespace\__loadF64($l2 + 24);
$t53 = namespace\__loadF64($l2 + 40);
$t54 = namespace\__loadF64($l2 + 64);
$t55 = namespace\__loadF64($l2 + 72);
$t56 = namespace\__loadF64($l2 + 80);
$t57 = namespace\__loadF64($l2 + 88);
F1235::run(($l3 + 160) & 0xFFFFFFFF, $l1, $l10, $t50, $t51, $t52, $t53, $t54, $t55, $t56, $t57, 0.0, 0.0);
$l4 = 0;
$l6 = 0;
if ((((namespace\__loadI328U($l3 + 160)) !== 1))) { goto B39; }
$l11 = (namespace\__loadF64($l3 + 176));
$l12 = (namespace\__loadF64($l3 + 168));
$l4 = 0;
$l6 = 0;
$t63 = ((namespace\__loadI328U($l3 + 184)) + 4294967295) & 0xFFFFFFFF;
if ($t63 === 0) { goto B247; } elseif ($t63 === 1) { goto B246; } elseif ($t63 === 2) { goto B245; } else { goto B39; }
B247:
$l6 = (($l12 < (0.0))) ? 0 : (\unpack('q', \pack('e', $l12))[1]);
$l4 = 1;
goto B39;
B246:
$l6 = \unpack('q', \pack('e', (namespace\__fdiv(($l10 * $l11), (100.0)))))[1];
$l4 = 1;
goto B39;
B245:
$l10 = $l12 + (namespace\__fdiv(($l10 * $l11), (100.0)));
$l6 = (($l10 < (0.0))) ? 0 : (\unpack('q', \pack('e', $l10))[1]);
$l4 = 1;
B39:
namespace\__storeI64($l0, $l4);
namespace\__storeI64($l0 + 8, $l6);
$__bloodpdfEngineG0 = ($l3 + 240) & 0xFFFFFFFF;
}
}
