
# COMPILE

```bash
javac -cp "web/WEB-INF/lib/*" -d web/WEB-INF/classes src/controller/*.java src/model/*.java src/repository/*.java src/service/*.java src/config/*.java src/messaging/*.java src/hashage/*.java
```

### transformation war

```bash
jar cf patient.war -C web .
```