#ifndef MODELDATA_H
#define MODELDATA_H

#include <QObject>

class ModelData : public QObject
{
    Q_OBJECT
public:
    ModelData(QObject *parent = nullptr);
};

#endif // MODELDATA_H
