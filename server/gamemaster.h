#ifndef GAMEMASTER_H
#define GAMEMASTER_H

#include <QObject>
#include "netclient.h"

class GameMaster : public NetClient
{
    Q_OBJECT
public:
    explicit GameMaster(QObject *parent = nullptr);
public slots:
    void readData();
};

#endif // GAMEMASTER_H
