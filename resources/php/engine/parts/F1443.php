<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1443 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0.0;
$l38 = 0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l13 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
$l14 = ((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l5;
$l15 = ((($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l6;
$l16 = ($l4 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l17 = $l12 & 1;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 4294967295;
$l22 = 0;
$l23 = 0;
$l7 = -1;
$l24 = 0;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l26 = $l7;
if ((($l15 === $l6))) { goto B47; }
if ((($l14 === $l6))) { goto B46; }
$l27 = (namespace\__loadI64($l16));
if ((!(($l27 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B45; }
$l7 = $l26;
$l12 = ($l2 + (namespace\__mul32((($l27 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
$l28 = (namespace\__loadI328U($l12));
$t5 = ($l28 + 4294967291) & 0xFFFFFFFF;
if ($t5 === 0) { goto B38; } elseif ($t5 === 1) { goto B59; } elseif ($t5 === 2) { goto B58; } else { goto B57; }
B59:
$l12 = (F1435::run((namespace\__loadI32($l12 + 8))));
$l28 = (namespace\__loadI328U($l12 + 237));
$t9 = namespace\__loadF64((($l12 + (($l28) ? 120 : 104)) & 0xFFFFFFFF));
$t10 = namespace\__loadF64((($l12 + (($l28) ? 112 : 96)) & 0xFFFFFFFF));
$l29 = $t9 + $t10;
$l28 = 0;
$l30 = (namespace\__loadI32($l12 + 232));
if ((($l30 < 14))) { goto B75; }
$t13 = namespace\__loadI64($l1 + 32);
$l28 = (int)(namespace\__ltu64(((($l30 + 4294967282) & 0xFFFFFFFF)), $t13));
B75:
$l8 = $l8 + $l29;
$t14 = namespace\__loadF64($l12 + 160);
$l29 = (namespace\__loadF64($l12 + 144));
$l31 = (namespace\__loadF64($l12 + 152));
F135::run(($l13 + 16) & 0xFFFFFFFF, $l28, $t14, $l29, $l31);
$t17 = namespace\__loadF64($l13 + 16);
$l29 = $l29 + $t17;
$l12 = (int)(($l29 > ($l9 + (1.0E-6))));
$l9 = ($l12) ? $l29 : $l9;
$l23 = ($l12 ^ 1) & $l23;
$t18 = namespace\__loadF64($l13 + 24);
$l29 = $l31 + $t18;
if ((($l10 > $l29))) { goto B39; }
if ((($l29 != $l29))) { goto B39; }
if ((($l10 == $l29))) { goto B101; }
$l7 = $l26;
$l10 = $l29;
goto B38;
B101:
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l10))[1]))))[1];
goto B39;
B58:
$l28 = (namespace\__loadI328U($l12 + 49));
$t23 = namespace\__loadF64((($l12 + (($l28) ? 40 : 24)) & 0xFFFFFFFF));
$t24 = namespace\__loadF64((($l12 + (($l28) ? 32 : 16)) & 0xFFFFFFFF));
$l8 = $l8 + ($t23 + $t24);
goto B39;
B57:
$l31 = 0.0;
if ((((namespace\__loadI328U($l12 + 344)) !== 1))) { goto B119; }
$t27 = namespace\__loadF64($l12 + 264);
$t28 = namespace\__loadF64($l12 + 272);
$l31 = $t27 + $t28;
B119:
$t29 = namespace\__loadF64($l12 + 192);
$l32 = $l8 + $t29;
$l33 = (int)(($l28 === 8));
if (($l33)) { goto B44; }
$l34 = 0;
$l35 = 0;
$l30 = (namespace\__loadI328U($l12 + 132));
if (($l30)) { goto B134; }
$l35 = 0;
if (((namespace\__loadI328U((($l12 + 88) & 0xFFFFFFFF))))) { goto B134; }
$l35 = 1;
if ((((namespace\__loadI32($l12 + 324)) !== $l21))) { goto B134; }
if ((((namespace\__loadF64($l12 + 216)) != $l20))) { goto B134; }
if ((((namespace\__loadF64($l12 + 200)) != $l19))) { goto B134; }
if ((((namespace\__loadF64($l12 + 208)) == $l18))) { goto B40; }
B134:
$l36 = (namespace\__loadI32($l12 + 324));
if ((($l36 < 14))) { goto B157; }
$t45 = namespace\__loadI64($l1 + 32);
$l34 = (int)(namespace\__ltu64(((($l36 + 4294967282) & 0xFFFFFFFF)), $t45));
B157:
$l8 = (namespace\__loadF64($l12 + 216));
$l29 = (namespace\__loadF64($l12 + 200));
$l37 = (namespace\__loadF64($l12 + 208));
F135::run($l13, $l34, $l8, $l29, $l37);
$l34 = ($l12 + 72) & 0xFFFFFFFF;
$l38 = $l30 | 4294967288;
$l36 = (int)(($l38 < 4294967294));
$l39 = (namespace\__loadF64($l13 + 8));
$l40 = (namespace\__loadF64($l13));
if (($l33)) { goto B43; }
if ((($l38 < 4294967294))) { goto B43; }
$l33 = (namespace\__loadI32($l12 + 324));
if ((($l33 < 14))) { goto B43; }
$l7 = (namespace\__loadI64($l1 + 32));
$l27 = (($l33 + 4294967282) & 0xFFFFFFFF);
$l41 = ((($l27 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? ((\floor((($l29 * (1.3333333333333333)) + (0.5)))) * (0.75)) : $l29;
if ((!(($l27 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B42; }
$l42 = (\floor((($l37 * (1.3333333333333333)) + (0.5)))) * (0.75);
goto B41;
B47:
namespace\__storeI64($l0 + 48, $l22);
namespace\__storeI64($l0 + 40, $l24);
namespace\__storeI64($l0 + 32, $l25);
namespace\__storeF64($l0 + 24, $l11);
namespace\__storeF64($l0 + 16, $l10);
namespace\__storeF64($l0 + 8, $l9);
namespace\__storeF64($l0, $l8);
namespace\__storeI328($l0 + 56, $l23 & 1);
$__bloodpdfEngineG0 = ($l13 + 32) & 0xFFFFFFFF;
return;
B46:
namespace\f48(1722380465, 31);
namespace\__trap();
B45:
namespace\f48(1722380465, 29);
namespace\__trap();
B44:
$l34 = ($l12 + 72) & 0xFFFFFFFF;
$l30 = (namespace\__loadI328U($l12 + 132));
$l36 = (int)((($l30 | 4294967288) < 4294967294));
$l35 = 0;
$l8 = (namespace\__loadF64($l12 + 216));
$l29 = (namespace\__loadF64($l12 + 200));
$l37 = (namespace\__loadF64($l12 + 208));
$l39 = ($l8 - ($l29 + $l37)) * (0.5);
$l40 = $l39;
B43:
$l41 = $l29;
B42:
$l42 = $l37;
B41:
$t61 = (($l30 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t61 === 0) { goto B233; } elseif ($t61 === 1) { goto B232; } elseif ($t61 === 2) { goto B232; } elseif ($t61 === 3) { goto B233; } else { goto B232; }
B233:
if ((($l11 > $l8))) { goto B231; }
if ((($l8 != $l8))) { goto B231; }
if ((($l11 == $l8))) { goto B241; }
$l11 = $l8;
goto B231;
B241:
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l11))[1]))))[1];
goto B231;
B232:
$l41 = $l40 + $l41;
$l42 = $l39 + $l42;
$l39 = (namespace\__loadF64($l12 + 224));
$t66 = namespace\__loadF64($l12 + 232);
$t67 = namespace\__loadF64($l12 + 240);
$t68 = namespace\__loadF64($l12 + 248);
$t69 = namespace\__loadF64($l12 + 256);
$l39 = (F136::run($l30, $l34, $l41, $l42, (($l39 > (0.0))) ? $l39 : $l8, $t66, $t67, $t68, $t69));
$l41 = $l41 - $l39;
$l30 = (int)(($l41 > ($l9 + (1.0E-6))));
if (((($l30 & $l36) === 1))) { goto B252; }
$l41 = ($l30) ? $l41 : $l9;
$l23 = $l30 | $l23;
goto B251;
B252:
$l23 = (int)(((namespace\__loadI328U((($l12 + 88) & 0xFFFFFFFF))) !== 0));
B251:
$l9 = $l42 + $l39;
if ((($l10 > $l9))) { goto B273; }
if ((($l9 != $l9))) { goto B273; }
if ((($l10 == $l9))) { goto B279; }
$l10 = $l9;
goto B273;
B279:
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l9))[1]) & (\unpack('q', \pack('e', $l10))[1]))))[1];
B273:
$l9 = $l41;
B231:
if ((($l35 === 0))) { goto B40; }
$l21 = (namespace\__loadI32($l12 + 324));
$l18 = $l37;
$l19 = $l29;
$l20 = $l8;
B40:
$l8 = $l31 + $l32;
$l7 = -1;
$t78 = $l28;
if ($t78 === 0) { goto B303; } elseif ($t78 === 1) { goto B304; } elseif ($t78 === 2) { goto B38; } elseif ($t78 === 3) { goto B302; } else { goto B38; }
B304:
$l25 = (\is_int($v64 = $l25 + 1) ? $v64 : namespace\__add64($l25, 1));
if (((((int)(($l25 === 0))) === 0))) { goto B38; }
namespace\f45(1722380465, 393);
namespace\__trap();
B303:
if ((($l17 === 0))) { goto B314; }
if ((($l26 === -1))) { goto B314; }
if ((!(($l26 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B301; }
$l7 = (namespace\__loadI64((($l4 + (((($l26 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B300; }
if (((F154::run(($l2 + (namespace\__mul32((($l7 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF)) & 1)) { goto B325; }
if (((((F158::run($l12)) & 1) === 0))) { goto B314; }
B325:
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
if ((($l24 === 0))) { goto B299; }
B314:
$l7 = $l6;
goto B38;
B302:
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
if (((((int)(($l22 === 0))) === 0))) { goto B38; }
namespace\f45(1722380465, 436);
namespace\__trap();
B301:
namespace\f48(1722380465, 415);
namespace\__trap();
B300:
namespace\f48(1722380465, 415);
namespace\__trap();
B299:
namespace\f45(1722380465, 422);
namespace\__trap();
B39:
$l7 = $l26;
B38:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l16 = ($l16 + 8) & 0xFFFFFFFF;
continue 1;
}
}
}
