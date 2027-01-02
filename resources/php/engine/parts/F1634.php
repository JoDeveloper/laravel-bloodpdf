<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1634 {
public static function run($l0, $l1, $l2, $l3) {
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l4 = (namespace\__loadF64($l2 + 24));
$l5 = (namespace\__loadF64($l2 + 16));
if (((((int)(($l5 <= (0.0)))) === 0))) { goto B9; }
if (((((int)(($l4 <= (0.0)))) === 0))) { goto B9; }
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l1)));
return;
B9:
if (($l3 & 1)) { goto B26; }
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l2)));
return;
B26:
$l6 = (namespace\__loadF64($l1));
$l7 = $l6;
$l8 = (namespace\__loadF64($l2));
if ((($l6 < $l8))) { goto B42; }
$l7 = $l6;
if ((($l8 != $l8))) { goto B42; }
$l7 = $l8;
if ((($l6 != $l8))) { goto B42; }
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) | (\unpack('q', \pack('e', $l6))[1]))))[1];
B42:
$l9 = (namespace\__loadF64($l1 + 8));
$l10 = $l9;
$l11 = (namespace\__loadF64($l2 + 8));
if ((($l9 < $l11))) { goto B58; }
$l10 = $l9;
if ((($l11 != $l11))) { goto B58; }
$l10 = $l11;
if ((($l9 != $l11))) { goto B58; }
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) | (\unpack('q', \pack('e', $l9))[1]))))[1];
B58:
$t23 = namespace\__loadF64($l1 + 16);
$l6 = $l6 + $t23;
$l5 = $l5 + $l8;
if ((($l6 > $l5))) { goto B71; }
if ((($l5 != $l5))) { goto B71; }
if ((($l6 == $l5))) { goto B79; }
$l6 = $l5;
goto B71;
B79:
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) & (\unpack('q', \pack('e', $l6))[1]))))[1];
B71:
$t27 = namespace\__loadF64($l1 + 24);
$l5 = $l9 + $t27;
$l4 = $l4 + $l11;
if ((($l5 > $l4))) { goto B87; }
if ((($l4 != $l4))) { goto B87; }
if ((($l5 == $l4))) { goto B95; }
$l5 = $l4;
goto B87;
B95:
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
B87:
namespace\__storeF64($l0 + 8, $l10);
namespace\__storeF64($l0, $l7);
namespace\__storeF64($l0 + 24, $l5 - $l10);
namespace\__storeF64($l0 + 16, $l6 - $l7);
}
}
