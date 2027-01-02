<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F885 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
if ((($l1 !== $l3))) { goto B13; }
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l1 === 0))) === 0))) { goto B19; }
$s0 = 1;
return $s0;
B19:
$l5 = ($l2 + $l4) & 0xFFFFFFFF;
$l6 = ($l0 + $l4) & 0xFFFFFFFF;
$t3 = (namespace\__loadI328U($l6));
if ($t3 === 0) { goto B52; } elseif ($t3 === 1) { goto B37; } elseif ($t3 === 2) { goto B51; } elseif ($t3 === 3) { goto B50; } elseif ($t3 === 4) { goto B49; } elseif ($t3 === 5) { goto B48; } elseif ($t3 === 6) { goto B47; } elseif ($t3 === 7) { goto B46; } elseif ($t3 === 8) { goto B45; } elseif ($t3 === 9) { goto B44; } elseif ($t3 === 10) { goto B43; } elseif ($t3 === 11) { goto B42; } elseif ($t3 === 12) { goto B41; } elseif ($t3 === 13) { goto B40; } elseif ($t3 === 14) { goto B39; } elseif ($t3 === 15) { goto B38; } else { goto B52; }
B52:
$l7 = 0;
if (((namespace\__loadI328U($l5)))) { goto B12; }
$l3 = (namespace\__loadI64((($l6 + 24) & 0xFFFFFFFF)));
$t7 = namespace\__loadI64((($l6 + 16) & 0xFFFFFFFF));
$l8 = (int)(($l3 < -6917529027641081856));
$l3 = ($l8) ? (((($l3 >> 56) & 255)) & 31) : $t7;
$l9 = (namespace\__loadI64((($l5 + 24) & 0xFFFFFFFF)));
$t9 = namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF));
$l10 = (int)(($l9 < -6917529027641081856));
if ((($l3 === (($l10) ? (((($l9 >> 56) & 255)) & 31) : $t9)))) { goto B27; }
goto B12;
B51:
if ((((namespace\__loadI328U($l5)) !== 2))) { goto B13; }
goto B26;
B50:
$l7 = 0;
if ((((namespace\__loadI328U($l5)) !== 3))) { goto B12; }
$l3 = (namespace\__loadI64((($l6 + 24) & 0xFFFFFFFF)));
$t16 = namespace\__loadI64((($l6 + 16) & 0xFFFFFFFF));
$l8 = (int)(($l3 < -6917529027641081856));
$l3 = ($l8) ? (((($l3 >> 56) & 255)) & 31) : $t16;
$l9 = (namespace\__loadI64((($l5 + 24) & 0xFFFFFFFF)));
$t18 = namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF));
$l10 = (int)(($l9 < -6917529027641081856));
if ((($l3 === (($l10) ? (((($l9 >> 56) & 255)) & 31) : $t18)))) { goto B28; }
goto B12;
B49:
$l7 = 0;
if ((((namespace\__loadI328U($l5)) !== 4))) { goto B12; }
$l3 = (namespace\__loadI64((($l6 + 24) & 0xFFFFFFFF)));
$t23 = namespace\__loadI64((($l6 + 16) & 0xFFFFFFFF));
$l11 = (int)(($l3 < -6917529027641081856));
$l3 = ($l11) ? (((($l3 >> 56) & 255)) & 31) : $t23;
$l9 = (namespace\__loadI64((($l5 + 24) & 0xFFFFFFFF)));
$t25 = namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF));
$l12 = (int)(($l9 < -6917529027641081856));
if ((($l3 === (($l12) ? (((($l9 >> 56) & 255)) & 31) : $t25)))) { goto B29; }
goto B12;
B48:
$l7 = 0;
if ((((namespace\__loadI328U($l5)) !== 5))) { goto B12; }
$l3 = (namespace\__loadI64((($l6 + 24) & 0xFFFFFFFF)));
$t30 = namespace\__loadI64((($l6 + 16) & 0xFFFFFFFF));
$l11 = (int)(($l3 < -6917529027641081856));
$l3 = ($l11) ? (((($l3 >> 56) & 255)) & 31) : $t30;
$l9 = (namespace\__loadI64((($l5 + 24) & 0xFFFFFFFF)));
$t32 = namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF));
$l12 = (int)(($l9 < -6917529027641081856));
if ((($l3 === (($l12) ? (((($l9 >> 56) & 255)) & 31) : $t32)))) { goto B30; }
goto B12;
B47:
$l7 = 0;
if ((((namespace\__loadI328U($l5)) !== 6))) { goto B12; }
$l3 = (namespace\__loadI64((($l6 + 24) & 0xFFFFFFFF)));
$t37 = namespace\__loadI64((($l6 + 16) & 0xFFFFFFFF));
$l11 = (int)(($l3 < -6917529027641081856));
$l3 = ($l11) ? (((($l3 >> 56) & 255)) & 31) : $t37;
$l9 = (namespace\__loadI64((($l5 + 24) & 0xFFFFFFFF)));
$t39 = namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF));
$l12 = (int)(($l9 < -6917529027641081856));
if ((($l3 === (($l12) ? (((($l9 >> 56) & 255)) & 31) : $t39)))) { goto B31; }
goto B12;
B46:
if ((((namespace\__loadI328U($l5)) !== 7))) { goto B13; }
goto B26;
B45:
if ((((namespace\__loadI328U($l5)) !== 8))) { goto B13; }
goto B26;
B44:
if ((((namespace\__loadI328U($l5)) !== 9))) { goto B13; }
goto B26;
B43:
if ((((namespace\__loadI328U($l5)) !== 10))) { goto B13; }
goto B26;
B42:
$l7 = 0;
if ((((namespace\__loadI328U($l5)) !== 11))) { goto B12; }
$l3 = (namespace\__loadI64((($l6 + 24) & 0xFFFFFFFF)));
$t52 = namespace\__loadI64((($l6 + 16) & 0xFFFFFFFF));
$l11 = (int)(($l3 < -6917529027641081856));
$l3 = ($l11) ? (((($l3 >> 56) & 255)) & 31) : $t52;
$l9 = (namespace\__loadI64((($l5 + 24) & 0xFFFFFFFF)));
$t54 = namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF));
$l12 = (int)(($l9 < -6917529027641081856));
if ((($l3 === (($l12) ? (((($l9 >> 56) & 255)) & 31) : $t54)))) { goto B32; }
goto B12;
B41:
$l7 = 0;
if ((((namespace\__loadI328U($l5)) !== 12))) { goto B12; }
$l3 = (namespace\__loadI64((($l6 + 24) & 0xFFFFFFFF)));
$t59 = namespace\__loadI64((($l6 + 16) & 0xFFFFFFFF));
$l11 = (int)(($l3 < -6917529027641081856));
$l3 = ($l11) ? (((($l3 >> 56) & 255)) & 31) : $t59;
$l9 = (namespace\__loadI64((($l5 + 24) & 0xFFFFFFFF)));
$t61 = namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF));
$l12 = (int)(($l9 < -6917529027641081856));
if ((($l3 === (($l12) ? (((($l9 >> 56) & 255)) & 31) : $t61)))) { goto B33; }
goto B12;
B40:
$l7 = 0;
if ((((namespace\__loadI328U($l5)) !== 13))) { goto B12; }
$l3 = (namespace\__loadI64((($l6 + 24) & 0xFFFFFFFF)));
$t66 = namespace\__loadI64((($l6 + 16) & 0xFFFFFFFF));
$l11 = (int)(($l3 < -6917529027641081856));
$l3 = ($l11) ? (((($l3 >> 56) & 255)) & 31) : $t66;
$l9 = (namespace\__loadI64((($l5 + 24) & 0xFFFFFFFF)));
$t68 = namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF));
$l12 = (int)(($l9 < -6917529027641081856));
if ((($l3 === (($l12) ? (((($l9 >> 56) & 255)) & 31) : $t68)))) { goto B34; }
goto B12;
B39:
$l7 = 0;
if ((((namespace\__loadI328U($l5)) !== 14))) { goto B12; }
$l3 = (namespace\__loadI64((($l6 + 24) & 0xFFFFFFFF)));
$t73 = namespace\__loadI64((($l6 + 16) & 0xFFFFFFFF));
$l11 = (int)(($l3 < -6917529027641081856));
$l3 = ($l11) ? (((($l3 >> 56) & 255)) & 31) : $t73;
$l9 = (namespace\__loadI64((($l5 + 24) & 0xFFFFFFFF)));
$t75 = namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF));
$l12 = (int)(($l9 < -6917529027641081856));
if ((($l3 === (($l12) ? (((($l9 >> 56) & 255)) & 31) : $t75)))) { goto B35; }
goto B12;
B38:
$l7 = 0;
if ((((namespace\__loadI328U($l5)) !== 15))) { goto B12; }
$l3 = (namespace\__loadI64((($l6 + 24) & 0xFFFFFFFF)));
$t80 = namespace\__loadI64((($l6 + 16) & 0xFFFFFFFF));
$l8 = (int)(($l3 < -6917529027641081856));
$l3 = ($l8) ? (((($l3 >> 56) & 255)) & 31) : $t80;
$l9 = (namespace\__loadI64((($l5 + 24) & 0xFFFFFFFF)));
$t82 = namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF));
$l10 = (int)(($l9 < -6917529027641081856));
if ((($l3 === (($l10) ? (((($l9 >> 56) & 255)) & 31) : $t82)))) { goto B36; }
goto B12;
B37:
if ((((namespace\__loadI328U($l5)) !== 1))) { goto B13; }
goto B26;
B36:
if ((($l3 === 0))) { goto B26; }
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$t87 = namespace\__loadI32($l6);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$t88 = namespace\__loadI32($l5);
if (((namespace\f21(($l8) ? $l6 : $t87, ($l10) ? $l5 : $t88, ($l3 & 0xFFFFFFFF))))) { goto B12; }
goto B26;
B35:
$l10 = (namespace\__loadI328U((($l6 + 56) & 0xFFFFFFFF)));
$l8 = (namespace\__loadI328U((($l5 + 56) & 0xFFFFFFFF)));
if ((($l3 === 0))) { goto B273; }
$l13 = ($l6 + 8) & 0xFFFFFFFF;
$t94 = namespace\__loadI32($l13);
$t95 = ($l11) ? $l13 : $t94;
$l11 = ($l5 + 8) & 0xFFFFFFFF;
$t96 = namespace\__loadI32($l11);
if (((namespace\f21($t95, ($l12) ? $l11 : $t96, ($l3 & 0xFFFFFFFF))))) { goto B12; }
B273:
$l3 = (namespace\__loadI64((($l6 + 48) & 0xFFFFFFFF)));
$t100 = namespace\__loadI64((($l6 + 40) & 0xFFFFFFFF));
$l12 = (int)(($l3 < -6917529027641081856));
$l3 = ($l12) ? (((($l3 >> 56) & 255)) & 31) : $t100;
$l9 = (namespace\__loadI64((($l5 + 48) & 0xFFFFFFFF)));
$t102 = namespace\__loadI64((($l5 + 40) & 0xFFFFFFFF));
$l11 = (int)(($l9 < -6917529027641081856));
if ((($l3 !== (($l11) ? (((($l9 >> 56) & 255)) & 31) : $t102)))) { goto B12; }
if ((($l3 === 0))) { goto B296; }
$l6 = ($l6 + 32) & 0xFFFFFFFF;
$t105 = namespace\__loadI32($l6);
$l5 = ($l5 + 32) & 0xFFFFFFFF;
$t106 = namespace\__loadI32($l5);
$l5 = (namespace\f21(($l12) ? $l6 : $t105, ($l11) ? $l5 : $t106, ($l3 & 0xFFFFFFFF)));
if (((($l10 & 255) !== ($l8 & 255)))) { goto B12; }
if (($l5)) { goto B12; }
goto B26;
B296:
if (((($l10 & 255) !== ($l8 & 255)))) { goto B12; }
goto B26;
B34:
$l10 = (namespace\__loadI328U((($l6 + 104) & 0xFFFFFFFF)));
$l8 = (namespace\__loadI328U((($l5 + 104) & 0xFFFFFFFF)));
if ((($l3 === 0))) { goto B319; }
$l13 = ($l6 + 8) & 0xFFFFFFFF;
$t114 = namespace\__loadI32($l13);
$t115 = ($l11) ? $l13 : $t114;
$l11 = ($l5 + 8) & 0xFFFFFFFF;
$t116 = namespace\__loadI32($l11);
if (((namespace\f21($t115, ($l12) ? $l11 : $t116, ($l3 & 0xFFFFFFFF))))) { goto B12; }
B319:
$l3 = (namespace\__loadI64((($l6 + 48) & 0xFFFFFFFF)));
$t120 = namespace\__loadI64((($l6 + 40) & 0xFFFFFFFF));
$l12 = (int)(($l3 < -6917529027641081856));
$l3 = ($l12) ? (((($l3 >> 56) & 255)) & 31) : $t120;
$l9 = (namespace\__loadI64((($l5 + 48) & 0xFFFFFFFF)));
$t122 = namespace\__loadI64((($l5 + 40) & 0xFFFFFFFF));
$l11 = (int)(($l9 < -6917529027641081856));
if ((($l3 !== (($l11) ? (((($l9 >> 56) & 255)) & 31) : $t122)))) { goto B12; }
if ((($l3 === 0))) { goto B342; }
$l13 = ($l6 + 32) & 0xFFFFFFFF;
$t125 = namespace\__loadI32($l13);
$t126 = ($l12) ? $l13 : $t125;
$l12 = ($l5 + 32) & 0xFFFFFFFF;
$t127 = namespace\__loadI32($l12);
if (((namespace\f21($t126, ($l11) ? $l12 : $t127, ($l3 & 0xFFFFFFFF))))) { goto B12; }
B342:
$l3 = (namespace\__loadI64((($l6 + 72) & 0xFFFFFFFF)));
$t131 = namespace\__loadI64((($l6 + 64) & 0xFFFFFFFF));
$l12 = (int)(($l3 < -6917529027641081856));
$l3 = ($l12) ? (((($l3 >> 56) & 255)) & 31) : $t131;
$l9 = (namespace\__loadI64((($l5 + 72) & 0xFFFFFFFF)));
$t133 = namespace\__loadI64((($l5 + 64) & 0xFFFFFFFF));
$l11 = (int)(($l9 < -6917529027641081856));
if ((($l3 !== (($l11) ? (((($l9 >> 56) & 255)) & 31) : $t133)))) { goto B12; }
if ((($l3 === 0))) { goto B365; }
$l13 = ($l6 + 56) & 0xFFFFFFFF;
$t136 = namespace\__loadI32($l13);
$t137 = ($l12) ? $l13 : $t136;
$l12 = ($l5 + 56) & 0xFFFFFFFF;
$t138 = namespace\__loadI32($l12);
if (((namespace\f21($t137, ($l11) ? $l12 : $t138, ($l3 & 0xFFFFFFFF))))) { goto B12; }
B365:
$l3 = (namespace\__loadI64((($l6 + 96) & 0xFFFFFFFF)));
$t142 = namespace\__loadI64((($l6 + 88) & 0xFFFFFFFF));
$l12 = (int)(($l3 < -6917529027641081856));
$l3 = ($l12) ? (((($l3 >> 56) & 255)) & 31) : $t142;
$l9 = (namespace\__loadI64((($l5 + 96) & 0xFFFFFFFF)));
$t144 = namespace\__loadI64((($l5 + 88) & 0xFFFFFFFF));
$l11 = (int)(($l9 < -6917529027641081856));
if ((($l3 !== (($l11) ? (((($l9 >> 56) & 255)) & 31) : $t144)))) { goto B12; }
if ((($l3 === 0))) { goto B388; }
$l6 = ($l6 + 80) & 0xFFFFFFFF;
$t147 = namespace\__loadI32($l6);
$l5 = ($l5 + 80) & 0xFFFFFFFF;
$t148 = namespace\__loadI32($l5);
if (((namespace\f21(($l12) ? $l6 : $t147, ($l11) ? $l5 : $t148, ($l3 & 0xFFFFFFFF))))) { goto B12; }
if (((($l10 & 255) !== ($l8 & 255)))) { goto B12; }
goto B26;
B388:
if (((($l10 & 255) !== ($l8 & 255)))) { goto B12; }
goto B26;
B33:
$l10 = (namespace\__loadI328U((($l6 + 80) & 0xFFFFFFFF)));
$l8 = (namespace\__loadI328U((($l5 + 80) & 0xFFFFFFFF)));
if ((($l3 === 0))) { goto B410; }
$l13 = ($l6 + 8) & 0xFFFFFFFF;
$t156 = namespace\__loadI32($l13);
$t157 = ($l11) ? $l13 : $t156;
$l11 = ($l5 + 8) & 0xFFFFFFFF;
$t158 = namespace\__loadI32($l11);
if (((namespace\f21($t157, ($l12) ? $l11 : $t158, ($l3 & 0xFFFFFFFF))))) { goto B12; }
B410:
$l3 = (namespace\__loadI64((($l6 + 48) & 0xFFFFFFFF)));
$t162 = namespace\__loadI64((($l6 + 40) & 0xFFFFFFFF));
$l12 = (int)(($l3 < -6917529027641081856));
$l3 = ($l12) ? (((($l3 >> 56) & 255)) & 31) : $t162;
$l9 = (namespace\__loadI64((($l5 + 48) & 0xFFFFFFFF)));
$t164 = namespace\__loadI64((($l5 + 40) & 0xFFFFFFFF));
$l11 = (int)(($l9 < -6917529027641081856));
if ((($l3 !== (($l11) ? (((($l9 >> 56) & 255)) & 31) : $t164)))) { goto B12; }
if ((($l3 === 0))) { goto B433; }
$l13 = ($l6 + 32) & 0xFFFFFFFF;
$t167 = namespace\__loadI32($l13);
$t168 = ($l12) ? $l13 : $t167;
$l12 = ($l5 + 32) & 0xFFFFFFFF;
$t169 = namespace\__loadI32($l12);
if (((namespace\f21($t168, ($l11) ? $l12 : $t169, ($l3 & 0xFFFFFFFF))))) { goto B12; }
B433:
$l3 = (namespace\__loadI64((($l6 + 72) & 0xFFFFFFFF)));
$t173 = namespace\__loadI64((($l6 + 64) & 0xFFFFFFFF));
$l12 = (int)(($l3 < -6917529027641081856));
$l3 = ($l12) ? (((($l3 >> 56) & 255)) & 31) : $t173;
$l9 = (namespace\__loadI64((($l5 + 72) & 0xFFFFFFFF)));
$t175 = namespace\__loadI64((($l5 + 64) & 0xFFFFFFFF));
$l11 = (int)(($l9 < -6917529027641081856));
if ((($l3 !== (($l11) ? (((($l9 >> 56) & 255)) & 31) : $t175)))) { goto B12; }
if ((($l3 === 0))) { goto B456; }
$l6 = ($l6 + 56) & 0xFFFFFFFF;
$t178 = namespace\__loadI32($l6);
$l5 = ($l5 + 56) & 0xFFFFFFFF;
$t179 = namespace\__loadI32($l5);
if (((namespace\f21(($l12) ? $l6 : $t178, ($l11) ? $l5 : $t179, ($l3 & 0xFFFFFFFF))))) { goto B12; }
if (((($l10 & 255) !== ($l8 & 255)))) { goto B12; }
goto B26;
B456:
if (((($l10 & 255) !== ($l8 & 255)))) { goto B12; }
goto B26;
B32:
$l10 = (namespace\__loadI328U((($l6 + 32) & 0xFFFFFFFF)));
$l8 = (namespace\__loadI328U((($l5 + 32) & 0xFFFFFFFF)));
if ((($l3 === 0))) { goto B478; }
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$t187 = namespace\__loadI32($l6);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$t188 = namespace\__loadI32($l5);
$l5 = (namespace\f21(($l11) ? $l6 : $t187, ($l12) ? $l5 : $t188, ($l3 & 0xFFFFFFFF)));
if (((($l10 & 255) !== ($l8 & 255)))) { goto B12; }
if (($l5)) { goto B12; }
goto B26;
B478:
if (((($l10 & 255) !== ($l8 & 255)))) { goto B12; }
goto B26;
B31:
$l10 = (namespace\__loadI328U((($l6 + 56) & 0xFFFFFFFF)));
$l8 = (namespace\__loadI328U((($l5 + 56) & 0xFFFFFFFF)));
if ((($l3 === 0))) { goto B501; }
$l13 = ($l6 + 8) & 0xFFFFFFFF;
$t196 = namespace\__loadI32($l13);
$t197 = ($l11) ? $l13 : $t196;
$l11 = ($l5 + 8) & 0xFFFFFFFF;
$t198 = namespace\__loadI32($l11);
if (((namespace\f21($t197, ($l12) ? $l11 : $t198, ($l3 & 0xFFFFFFFF))))) { goto B12; }
B501:
$l3 = (namespace\__loadI64((($l6 + 48) & 0xFFFFFFFF)));
$t202 = namespace\__loadI64((($l6 + 40) & 0xFFFFFFFF));
$l12 = (int)(($l3 < -6917529027641081856));
$l3 = ($l12) ? (((($l3 >> 56) & 255)) & 31) : $t202;
$l9 = (namespace\__loadI64((($l5 + 48) & 0xFFFFFFFF)));
$t204 = namespace\__loadI64((($l5 + 40) & 0xFFFFFFFF));
$l11 = (int)(($l9 < -6917529027641081856));
if ((($l3 !== (($l11) ? (((($l9 >> 56) & 255)) & 31) : $t204)))) { goto B12; }
if ((($l3 === 0))) { goto B524; }
$l6 = ($l6 + 32) & 0xFFFFFFFF;
$t207 = namespace\__loadI32($l6);
$l5 = ($l5 + 32) & 0xFFFFFFFF;
$t208 = namespace\__loadI32($l5);
if (((namespace\f21(($l12) ? $l6 : $t207, ($l11) ? $l5 : $t208, ($l3 & 0xFFFFFFFF))))) { goto B12; }
if (((($l10 & 255) !== ($l8 & 255)))) { goto B12; }
goto B26;
B524:
if (((($l10 & 255) !== ($l8 & 255)))) { goto B12; }
goto B26;
B30:
$l10 = (namespace\__loadI328U((($l6 + 32) & 0xFFFFFFFF)));
$l8 = (namespace\__loadI328U((($l5 + 32) & 0xFFFFFFFF)));
if ((($l3 === 0))) { goto B546; }
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$t216 = namespace\__loadI32($l6);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$t217 = namespace\__loadI32($l5);
if (((namespace\f21(($l11) ? $l6 : $t216, ($l12) ? $l5 : $t217, ($l3 & 0xFFFFFFFF))))) { goto B12; }
if (((($l10 & 255) !== ($l8 & 255)))) { goto B12; }
goto B26;
B546:
if (((($l10 & 255) !== ($l8 & 255)))) { goto B12; }
goto B26;
B29:
$l10 = (namespace\__loadI328U((($l6 + 32) & 0xFFFFFFFF)));
$l8 = (namespace\__loadI328U((($l5 + 32) & 0xFFFFFFFF)));
if ((($l3 === 0))) { goto B568; }
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$t225 = namespace\__loadI32($l6);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$t226 = namespace\__loadI32($l5);
$l5 = (namespace\f21(($l11) ? $l6 : $t225, ($l12) ? $l5 : $t226, ($l3 & 0xFFFFFFFF)));
if (((($l10 & 255) !== ($l8 & 255)))) { goto B12; }
if (($l5)) { goto B12; }
goto B26;
B568:
if (((($l10 & 255) !== ($l8 & 255)))) { goto B12; }
goto B26;
B28:
if ((($l3 === 0))) { goto B26; }
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$t232 = namespace\__loadI32($l6);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$t233 = namespace\__loadI32($l5);
if (((namespace\f21(($l8) ? $l6 : $t232, ($l10) ? $l5 : $t233, ($l3 & 0xFFFFFFFF))))) { goto B12; }
goto B26;
B27:
if ((($l3 === 0))) { goto B26; }
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$t237 = namespace\__loadI32($l6);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$t238 = namespace\__loadI32($l5);
if (((namespace\f21(($l8) ? $l6 : $t237, ($l10) ? $l5 : $t238, ($l3 & 0xFFFFFFFF))))) { goto B12; }
B26:
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l4 = ($l4 + 112) & 0xFFFFFFFF;
continue 1;
}
B13:
$l7 = 0;
B12:
return $l7;
}
}
