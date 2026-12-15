// Entry file for hosts that load the app with require(), such as Hostinger's
// LiteSpeed Node.js runner. The server itself is an ES module (http.js).
import("./http.js").catch((err) => {
  console.error(err);
  process.exit(1);
});
