<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1884 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
$l10 = 0.0;
$l11 = 0;
$l9 = $l1;
if ((($l1 < $l3))) { goto B4; }
$l9 = $l1;
if ((($l3 != $l3))) { goto B4; }
$l9 = $l3;
if ((($l1 != $l3))) { goto B4; }
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l1))[1]))))[1];
B4:
$l10 = $l1;
if ((($l1 > $l3))) { goto B16; }
$l10 = $l1;
if ((($l3 != $l3))) { goto B16; }
$l10 = $l3;
if ((($l1 != $l3))) { goto B16; }
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l1))[1]))))[1];
B16:
if ((($l9 > $l5))) { goto B27; }
if ((($l10 < $l4))) { goto B27; }
if (((((int)(($l1 >= $l4))) === 0))) { goto B32; }
if (((((int)(($l1 <= $l5))) === 0))) { goto B32; }
$l11 = (namespace\__loadI328U($l6));
if ((($l11 !== 1))) { goto B38; }
$t12 = namespace\__loadF64($l7);
if (((((int)(($l0 < $t12))) === 0))) { goto B37; }
B38:
namespace\__storeF64($l7, $l0);
B37:
if ((($l11 === 0))) { goto B50; }
$t15 = namespace\__loadF64($l8);
if (((((int)(($l0 > $t15))) === 0))) { goto B49; }
B50:
namespace\__storeF64($l8, $l0);
B49:
namespace\__storeI328($l6, 1);
B32:
if (((((int)(($l3 >= $l4))) === 0))) { goto B61; }
if (((((int)(($l3 <= $l5))) === 0))) { goto B61; }
$l11 = (namespace\__loadI328U($l6));
if ((($l11 !== 1))) { goto B67; }
$t21 = namespace\__loadF64($l7);
if (((((int)(($l2 < $t21))) === 0))) { goto B66; }
B67:
namespace\__storeF64($l7, $l2);
B66:
if ((($l11 === 0))) { goto B79; }
$t24 = namespace\__loadF64($l8);
if (((((int)(($l2 > $t24))) === 0))) { goto B78; }
B79:
namespace\__storeF64($l8, $l2);
B78:
namespace\__storeI328($l6, 1);
B61:
$l3 = $l3 - $l1;
if (((((int)(((\abs($l3)) > (1.0E-9)))) === 0))) { goto B27; }
$l9 = namespace\__fdiv(($l4 - $l1), $l3);
if (((((int)(($l9 >= (0.0)))) === 0))) { goto B93; }
if (((((int)(($l9 <= (1.0)))) === 0))) { goto B93; }
$l9 = $l0 + (($l2 - $l0) * $l9);
$l11 = (namespace\__loadI328U($l6));
if ((($l11 !== 1))) { goto B101; }
$t31 = namespace\__loadF64($l7);
if (((((int)(($l9 < $t31))) === 0))) { goto B100; }
B101:
namespace\__storeF64($l7, $l9);
B100:
if ((($l11 === 0))) { goto B113; }
$t34 = namespace\__loadF64($l8);
if (((((int)(($l9 > $t34))) === 0))) { goto B112; }
B113:
namespace\__storeF64($l8, $l9);
B112:
namespace\__storeI328($l6, 1);
B93:
$l3 = namespace\__fdiv(($l5 - $l1), $l3);
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B27; }
if (((((int)(($l3 <= (1.0)))) === 0))) { goto B27; }
$l3 = $l0 + (($l2 - $l0) * $l3);
$l11 = (namespace\__loadI328U($l6));
if ((($l11 !== 1))) { goto B131; }
$t40 = namespace\__loadF64($l7);
if (((((int)(($l3 < $t40))) === 0))) { goto B130; }
B131:
namespace\__storeF64($l7, $l3);
B130:
if ((($l11 === 0))) { goto B143; }
$t43 = namespace\__loadF64($l8);
if (((((int)(($l3 > $t43))) === 0))) { goto B142; }
B143:
namespace\__storeF64($l8, $l3);
B142:
namespace\__storeI328($l6, 1);
B27:
}
}
